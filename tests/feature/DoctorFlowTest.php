<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class DoctorFlowTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = false;

    private function createDoctor(string $label, string $status = 'offline'): array
    {
        $userModel   = new \App\Models\UserModel();
        $doctorModel = new \App\Models\DoctorModel();

        $email  = 'docflow-' . $label . '-' . uniqid() . '@example.com';
        $userId = (int) $userModel->insert([
            'name'     => 'dr. ' . ucfirst($label),
            'email'    => $email,
            'phone'    => '0812555500' . random_int(10, 99),
            'password' => 'sandiDokter123',
            'role'     => 'doctor',
        ]);
        $doctorId = (int) $doctorModel->insert([
            'user_id'          => $userId,
            'specialization'   => 'Dokter Umum',
            'consultation_fee' => 50000,
            'is_verified'      => 1,
            'status'           => $status,
        ]);

        return [
            'user_id'   => $userId,
            'doctor_id' => $doctorId,
            'email'     => $email,
            'session'   => [
                'user_id'    => $userId,
                'name'       => 'dr. ' . ucfirst($label),
                'email'      => $email,
                'role'       => 'doctor',
                'isLoggedIn' => true,
            ],
        ];
    }

    private function createPatient(string $label): array
    {
        $userModel    = new \App\Models\UserModel();
        $patientModel = new \App\Models\PatientModel();

        $userId = (int) $userModel->insert([
            'name'     => 'Pasien ' . ucfirst($label),
            'email'    => 'docflow-pat-' . $label . '-' . uniqid() . '@example.com',
            'phone'    => '0812555511' . random_int(10, 99),
            'password' => 'rahasia123',
            'role'     => 'patient',
        ]);
        $patientId = (int) $patientModel->insert([
            'user_id' => $userId,
            'gender'  => 'male',
        ]);

        return ['user_id' => $userId, 'patient_id' => $patientId];
    }

    public function testDoctorStatusChangesOnlyViaLoginToggleLogoutAndNotLanding(): void
    {
        $userModel   = new \App\Models\UserModel();
        $doctorModel = new \App\Models\DoctorModel();
        $auditModel  = new \App\Models\AuditLogModel();

        $doc = $this->createDoctor('status-cycle', 'offline');

        try {
            // 1. Login -> online
            $loginRes = $this->post('/auth/login', [
                'email'    => $doc['email'],
                'password' => 'sandiDokter123',
            ]);
            $loginRes->assertRedirectTo('/doctor');
            $this->assertSame('online', $doctorModel->find($doc['doctor_id'])['status']);

            // 2. Membuka landing page tidak mengubah status online
            $this->get('/')->assertOK();
            $this->get('/')->assertOK();
            $this->assertSame('online', $doctorModel->find($doc['doctor_id'])['status']);

            // 3. Toggle status -> offline, dan landing tidak mengubahnya
            $toggleOff = $this->withSession($doc['session'])->post('/doctor/profile/toggle-status');
            $toggleOff->assertRedirectTo('doctor/profile');
            $this->assertSame('offline', $doctorModel->find($doc['doctor_id'])['status']);

            $this->get('/')->assertOK();
            $this->assertSame('offline', $doctorModel->find($doc['doctor_id'])['status']);

            // 4. Toggle status kembali -> online
            $toggleOn = $this->withSession($doc['session'])->post('/doctor/profile/toggle-status');
            $toggleOn->assertRedirectTo('doctor/profile');
            $this->assertSame('online', $doctorModel->find($doc['doctor_id'])['status']);

            // 5. Logout -> kembali offline
            $logoutRes = $this->withSession($doc['session'])->get('/logout');
            $logoutRes->assertRedirectTo('/auth/login');
            $this->assertSame('offline', $doctorModel->find($doc['doctor_id'])['status']);
        } finally {
            $auditModel->where('user_id', $doc['user_id'])->delete();
            $doctorModel->delete($doc['doctor_id']);
            $userModel->delete($doc['user_id']);
        }
    }

    public function testDoctorAcceptsAndRejectsOwnAppointmentsAndBlocksOtherDoctor(): void
    {
        $userModel         = new \App\Models\UserModel();
        $doctorModel       = new \App\Models\DoctorModel();
        $patientModel      = new \App\Models\PatientModel();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $notifModel        = new \App\Models\NotificationModel();

        $maxNotif = (int) (($notifModel->selectMax('id')->first()['id']) ?? 0);

        $docA = $this->createDoctor('owner-a', 'online');
        $docB = $this->createDoctor('other-b', 'online');
        $pat  = $this->createPatient('apt-target');

        $aptAcceptId = (int) $appointmentModel->insert([
            'patient_id'       => $pat['patient_id'],
            'doctor_id'        => $docA['doctor_id'],
            'appointment_date' => date('Y-m-d', strtotime('+1 day')),
            'time_slot'        => '09:00:00',
            'reason'           => 'Uji terima janji',
            'queue_number'     => 'Q-DOC1',
            'status'           => 'pending',
        ]);
        $aptRejectId = (int) $appointmentModel->insert([
            'patient_id'       => $pat['patient_id'],
            'doctor_id'        => $docA['doctor_id'],
            'appointment_date' => date('Y-m-d', strtotime('+1 day')),
            'time_slot'        => '10:00:00',
            'reason'           => 'Uji tolak janji',
            'queue_number'     => 'Q-DOC2',
            'status'           => 'pending',
        ]);

        try {
            // 1. Dokter lain (docB) ditolak saat mencoba menerima atau menolak janji milik docA
            $resOtherAccept = $this->withSession($docB['session'])->post('/doctor/accept_appointment', [
                'appointment_id' => $aptAcceptId,
            ]);
            $resOtherAccept->assertRedirect();
            $resOtherAccept->assertSessionHas('error');
            $this->assertSame('pending', $appointmentModel->find($aptAcceptId)['status']);
            $this->assertNull($consultationModel->where('appointment_id', $aptAcceptId)->first());

            $resOtherReject = $this->withSession($docB['session'])->post('/doctor/reject_appointment', [
                'appointment_id' => $aptRejectId,
            ]);
            $resOtherReject->assertRedirect();
            $resOtherReject->assertSessionHas('error');
            $this->assertSame('pending', $appointmentModel->find($aptRejectId)['status']);

            // 2. Dokter pemilik (docA) menerima janji -> Dikonfirmasi (confirmed) + sesi konsultasi aktif
            $resAccept = $this->withSession($docA['session'])->post('/doctor/accept_appointment', [
                'appointment_id' => $aptAcceptId,
            ]);
            $resAccept->assertRedirectTo('doctor/consultation');
            $resAccept->assertSessionHas('success');
            $this->assertSame('confirmed', $appointmentModel->find($aptAcceptId)['status']);

            $consultation = $consultationModel->where('appointment_id', $aptAcceptId)->first();
            $this->assertNotNull($consultation);
            $this->assertSame('active', $consultation['status']);

            // 3. Dokter pemilik (docA) menolak janji -> Dibatalkan (cancelled)
            $resReject = $this->withSession($docA['session'])->post('/doctor/reject_appointment', [
                'appointment_id' => $aptRejectId,
            ]);
            $resReject->assertRedirectTo('doctor/consultation');
            $resReject->assertSessionHas('success');
            $this->assertSame('cancelled', $appointmentModel->find($aptRejectId)['status']);

            // Pastikan label bahasa Indonesia Dikonfirmasi tampil pada halaman konsultasi dokter
            $page = $this->withSession($docA['session'])->get('/doctor/consultation');
            $page->assertStatus(200);
            $page->assertSee('Dikonfirmasi');
        } finally {
            $consultationModel->where('appointment_id', $aptAcceptId)->delete();
            $appointmentModel->delete([$aptAcceptId, $aptRejectId]);
            $notifModel->where('id >', $maxNotif)->delete();
            $patientModel->delete($pat['patient_id']);
            $doctorModel->delete([$docA['doctor_id'], $docB['doctor_id']]);
            $userModel->delete([$docA['user_id'], $docB['user_id'], $pat['user_id']]);
        }
    }

    public function testEndConsultationWritesMedicalRecordWithVitalsAndSummary(): void
    {
        $userModel         = new \App\Models\UserModel();
        $doctorModel       = new \App\Models\DoctorModel();
        $patientModel      = new \App\Models\PatientModel();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $recordModel       = new \App\Models\MedicalRecordModel();

        $doc = $this->createDoctor('end-consult', 'online');
        $pat = $this->createPatient('end-consult');

        $appointmentId = (int) $appointmentModel->insert([
            'patient_id'       => $pat['patient_id'],
            'doctor_id'        => $doc['doctor_id'],
            'appointment_date' => date('Y-m-d'),
            'time_slot'        => '11:00:00',
            'reason'           => 'Pusing ringan',
            'queue_number'     => 'Q-END1',
            'status'           => 'confirmed',
        ]);
        $consultationId = (int) $consultationModel->insert([
            'appointment_id' => $appointmentId,
            'diagnosis'      => '',
            'doctor_notes'   => '',
            'status'         => 'active',
        ]);

        try {
            $res = $this->withSession($doc['session'])->post('/doctor/end_consultation', [
                'appointment_id' => $appointmentId,
                'diagnosis'      => 'Cephalgia Ringan',
                'doctor_notes'   => 'Perbanyak istirahat dan hidrasi',
                'follow_up'      => 'Kontrol 3 hari bila belum membaik',
                'blood_pressure' => '122/80',
                'weight'         => '68.5',
                'height'         => '172',
            ]);

            $res->assertRedirectTo('doctor/consultation');
            $res->assertSessionHas('success');

            $this->assertSame('completed', $appointmentModel->find($appointmentId)['status']);

            $conAfter = $consultationModel->find($consultationId);
            $this->assertSame('ended', $conAfter['status']);
            $this->assertSame('Cephalgia Ringan', $conAfter['diagnosis']);

            $record = $recordModel->where('consultation_id', $consultationId)->first();
            $this->assertNotNull($record);
            $this->assertSame($pat['patient_id'], (int) $record['patient_id']);
            $this->assertSame('122/80', $record['blood_pressure']);
            $this->assertSame(68.5, (float) $record['weight']);
            $this->assertSame(172.0, (float) $record['height']);
            $this->assertStringContainsString('Cephalgia Ringan', (string) $record['summary']);
            $this->assertStringContainsString('Perbanyak istirahat dan hidrasi', (string) $record['summary']);
        } finally {
            $recordModel->where('consultation_id', $consultationId)->delete();
            $consultationModel->delete($consultationId);
            $appointmentModel->delete($appointmentId);
            $patientModel->delete($pat['patient_id']);
            $doctorModel->delete($doc['doctor_id']);
            $userModel->delete([$doc['user_id'], $pat['user_id']]);
        }
    }

    public function testWritePrescriptionSavesUnitPriceFromCurrentConstant(): void
    {
        helper('icon');

        $userModel         = new \App\Models\UserModel();
        $doctorModel       = new \App\Models\DoctorModel();
        $patientModel      = new \App\Models\PatientModel();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $prescriptionModel = new \App\Models\PrescriptionModel();
        $itemModel         = new \App\Models\PrescriptionItemModel();
        $recordModel       = new \App\Models\MedicalRecordModel();
        $notifModel        = new \App\Models\NotificationModel();

        $maxNotif = (int) (($notifModel->selectMax('id')->first()['id']) ?? 0);

        $doc = $this->createDoctor('write-rx', 'online');
        $pat = $this->createPatient('write-rx');

        $appointmentId = (int) $appointmentModel->insert([
            'patient_id'       => $pat['patient_id'],
            'doctor_id'        => $doc['doctor_id'],
            'appointment_date' => date('Y-m-d'),
            'time_slot'        => '13:00:00',
            'reason'           => 'Demam dan batuk',
            'queue_number'     => 'Q-WRX1',
            'status'           => 'confirmed',
        ]);
        $consultationId = (int) $consultationModel->insert([
            'appointment_id' => $appointmentId,
            'diagnosis'      => '',
            'doctor_notes'   => '',
            'status'         => 'active',
        ]);

        try {
            $res = $this->withSession($doc['session'])->post('/doctor/write_prescription', [
                'appointment_id' => (string) $appointmentId,
                'diagnosis'      => 'ISPA Akut',
                'notes'          => 'Minum setelah makan',
                'blood_pressure' => '118/78',
                'weight'         => '60',
                'height'         => '165',
                'medicine_name'  => ['Paracetamol 500mg', 'Cetirizine 10mg'],
                'dosage'         => ['500mg', '10mg'],
                'frequency'      => ['3x1', '1x1'],
                'duration'       => ['3 hari', '5 hari'],
                'quantity'       => ['2', '1'],
            ]);

            $res->assertRedirectTo('doctor/consultation');
            $res->assertSessionHas('success');

            $this->assertSame('completed', $appointmentModel->find($appointmentId)['status']);

            $rx = $prescriptionModel->where('consultation_id', $consultationId)->first();
            $this->assertNotNull($rx);
            $this->assertSame('issued', $rx['status']);

            $items = $itemModel->where('prescription_id', $rx['id'])->orderBy('id', 'ASC')->findAll();
            $this->assertCount(2, $items);
            foreach ($items as $item) {
                $this->assertSame((float) ORION_MEDICINE_UNIT_PRICE, (float) $item['unit_price']);
            }
            $this->assertSame(3 * (float) ORION_MEDICINE_UNIT_PRICE, calculate_prescription_cost($items));
        } finally {
            $rxRows = $prescriptionModel->where('consultation_id', $consultationId)->findAll();
            foreach ($rxRows as $rxRow) {
                $itemModel->where('prescription_id', $rxRow['id'])->delete();
            }
            $prescriptionModel->where('consultation_id', $consultationId)->delete();
            $recordModel->where('consultation_id', $consultationId)->delete();
            $consultationModel->delete($consultationId);
            $appointmentModel->delete($appointmentId);
            $notifModel->where('id >', $maxNotif)->delete();
            $patientModel->delete($pat['patient_id']);
            $doctorModel->delete($doc['doctor_id']);
            $userModel->delete([$doc['user_id'], $pat['user_id']]);
        }
    }

    public function testDoctorHistoryListAndProfileOnlyShowLoggedInDoctorsVisits(): void
    {
        $userModel         = new \App\Models\UserModel();
        $doctorModel       = new \App\Models\DoctorModel();
        $patientModel      = new \App\Models\PatientModel();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $recordModel       = new \App\Models\MedicalRecordModel();

        $docA = $this->createDoctor('hist-alpha', 'online');
        $docB = $this->createDoctor('hist-beta', 'online');
        $pat  = $this->createPatient('hist-shared');

        $appA = (int) $appointmentModel->insert([
            'patient_id'       => $pat['patient_id'],
            'doctor_id'        => $docA['doctor_id'],
            'appointment_date' => '2026-12-01',
            'time_slot'        => '09:00:00',
            'reason'           => 'Keluhan Alpha',
            'queue_number'     => 'Q-HA1',
            'status'           => 'completed',
        ]);
        $conA = (int) $consultationModel->insert([
            'appointment_id' => $appA,
            'doctor_notes'   => 'Catatan Alpha',
            'diagnosis'      => 'Diagnosis Khusus Alpha',
            'status'         => 'ended',
        ]);
        $recA = (int) $recordModel->insert([
            'patient_id'      => $pat['patient_id'],
            'consultation_id' => $conA,
            'blood_pressure'  => '112/72',
            'weight'          => 61.0,
            'height'          => 167.0,
            'summary'         => 'Ringkasan Khusus Alpha',
        ]);

        $appB = (int) $appointmentModel->insert([
            'patient_id'       => $pat['patient_id'],
            'doctor_id'        => $docB['doctor_id'],
            'appointment_date' => '2026-12-02',
            'time_slot'        => '10:00:00',
            'reason'           => 'Keluhan Beta',
            'queue_number'     => 'Q-HB1',
            'status'           => 'completed',
        ]);
        $conB = (int) $consultationModel->insert([
            'appointment_id' => $appB,
            'doctor_notes'   => 'Catatan Beta',
            'diagnosis'      => 'Diagnosis Khusus Beta',
            'status'         => 'ended',
        ]);
        $recB = (int) $recordModel->insert([
            'patient_id'      => $pat['patient_id'],
            'consultation_id' => $conB,
            'blood_pressure'  => '146/94',
            'weight'          => 63.0,
            'height'          => 167.0,
            'summary'         => 'Ringkasan Khusus Beta',
        ]);

        try {
            // Daftar riwayat pasien dokter A hanya menampilkan kunjungan dokter A
            $histA = $this->withSession($docA['session'])->get('/doctor/patientHistory?id=' . $pat['patient_id']);
            $histA->assertStatus(200);
            $histBodyA = $histA->getBody();
            $this->assertStringContainsString('Diagnosis Khusus Alpha', $histBodyA);
            $this->assertStringContainsString('112/72', $histBodyA);
            $this->assertStringNotContainsString('Diagnosis Khusus Beta', $histBodyA);
            $this->assertStringNotContainsString('146/94', $histBodyA);

            // Profil pasien dokter A juga hanya menampilkan kunjungan dokter A
            $profA = $this->withSession($docA['session'])->get('/doctor/patient_profile/' . $pat['patient_id']);
            $profA->assertStatus(200);
            $profBodyA = $profA->getBody();
            $this->assertStringContainsString('Diagnosis Khusus Alpha', $profBodyA);
            $this->assertStringContainsString('112/72', $profBodyA);
            $this->assertStringNotContainsString('Diagnosis Khusus Beta', $profBodyA);
            $this->assertStringNotContainsString('146/94', $profBodyA);

            // Sebaliknya, dokter B hanya melihat kunjungan dokter B
            $histB = $this->withSession($docB['session'])->get('/doctor/patientHistory?id=' . $pat['patient_id']);
            $histB->assertStatus(200);
            $histBodyB = $histB->getBody();
            $this->assertStringContainsString('Diagnosis Khusus Beta', $histBodyB);
            $this->assertStringContainsString('146/94', $histBodyB);
            $this->assertStringNotContainsString('Diagnosis Khusus Alpha', $histBodyB);
            $this->assertStringNotContainsString('112/72', $histBodyB);
        } finally {
            $recordModel->delete([$recA, $recB]);
            $consultationModel->delete([$conA, $conB]);
            $appointmentModel->delete([$appA, $appB]);
            $patientModel->delete($pat['patient_id']);
            $doctorModel->delete([$docA['doctor_id'], $docB['doctor_id']]);
            $userModel->delete([$docA['user_id'], $docB['user_id'], $pat['user_id']]);
        }
    }
}
