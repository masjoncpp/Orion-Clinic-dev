<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class PatientFlowTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = false;

    private function nextWeekdayDate(): array
    {
        $daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $ts       = strtotime('+1 day');
        while (in_array((int) date('w', $ts), [0, 6], true)) {
            $ts = strtotime('+1 day', $ts);
        }

        return [
            'date'     => date('Y-m-d', $ts),
            'day_name' => $daysIndo[(int) date('w', $ts)],
        ];
    }

    private function createDoctorWithSchedule(float $fee = 75000.0): array
    {
        $userModel     = new \App\Models\UserModel();
        $doctorModel   = new \App\Models\DoctorModel();
        $scheduleModel = new \App\Models\DoctorScheduleModel();

        $day = $this->nextWeekdayDate();

        $docUserId = (int) $userModel->insert([
            'name'     => 'dr. Pasien Flow ' . uniqid(),
            'email'    => 'patflow-doc-' . uniqid() . '@example.com',
            'phone'    => '0812666600' . random_int(10, 99),
            'password' => 'rahasia123',
            'role'     => 'doctor',
        ]);
        $doctorId = (int) $doctorModel->insert([
            'user_id'          => $docUserId,
            'specialization'   => 'Dokter Umum',
            'consultation_fee' => $fee,
            'is_verified'      => 1,
            'status'           => 'online',
        ]);
        $scheduleId = (int) $scheduleModel->insert([
            'doctor_id'   => $doctorId,
            'day_of_week' => $day['day_name'],
            'start_time'  => '08:00:00',
            'end_time'    => '17:00:00',
            'is_active'   => 1,
        ]);

        return [
            'doc_user_id' => $docUserId,
            'doctor_id'   => $doctorId,
            'schedule_id' => $scheduleId,
            'date'        => $day['date'],
            'day_name'    => $day['day_name'],
        ];
    }

    private function createPatient(string $label): array
    {
        $userModel    = new \App\Models\UserModel();
        $patientModel = new \App\Models\PatientModel();

        $email  = 'patflow-' . $label . '-' . uniqid() . '@example.com';
        $userId = (int) $userModel->insert([
            'name'     => 'Pasien ' . ucfirst($label),
            'email'    => $email,
            'phone'    => '0812666611' . random_int(10, 99),
            'password' => 'rahasia123',
            'role'     => 'patient',
        ]);
        $patientId = (int) $patientModel->insert([
            'user_id' => $userId,
            'gender'  => 'male',
        ]);

        return [
            'user_id'    => $userId,
            'patient_id' => $patientId,
            'session'    => [
                'user_id'    => $userId,
                'name'       => 'Pasien ' . ucfirst($label),
                'email'      => $email,
                'role'       => 'patient',
                'isLoggedIn' => true,
            ],
        ];
    }

    public function testBookingRejectsPastDateAndDoubleSlotAndAcceptsFreeSlot(): void
    {
        $userModel        = new \App\Models\UserModel();
        $doctorModel      = new \App\Models\DoctorModel();
        $scheduleModel    = new \App\Models\DoctorScheduleModel();
        $patientModel     = new \App\Models\PatientModel();
        $appointmentModel = new \App\Models\AppointmentModel();
        $paymentModel     = new \App\Models\PaymentModel();
        $notifModel       = new \App\Models\NotificationModel();

        $maxNotif = (int) (($notifModel->selectMax('id')->first()['id']) ?? 0);
        $doc      = $this->createDoctorWithSchedule(60000.0);
        $patA     = $this->createPatient('book-a');
        $patB     = $this->createPatient('book-b');

        $createdAptIds = [];
        $createdPayIds = [];

        try {
            // 1. Booking tanggal lampau ditolak
            $yesterday = date('Y-m-d', strtotime('-1 day'));
            $resPast   = $this->withSession($patA['session'])->post('/patient/book_appointment', [
                'doctor_id'        => $doc['doctor_id'],
                'appointment_date' => $yesterday,
                'time_slot'        => '09:00',
                'reason'           => 'Uji tanggal lampau',
            ]);
            $resPast->assertRedirect();
            $resPast->assertSessionHas('error');
            $this->assertStringContainsString('masa lampau', strtolower((string) session()->getFlashdata('error')));
            $this->assertSame(0, $appointmentModel->where('doctor_id', $doc['doctor_id'])->countAllResults());

            // 2. Booking slot bebas berhasil
            $resFree = $this->withSession($patA['session'])->post('/patient/book_appointment', [
                'doctor_id'        => $doc['doctor_id'],
                'appointment_date' => $doc['date'],
                'time_slot'        => '10:00',
                'reason'           => 'Uji slot bebas',
            ]);
            $resFree->assertRedirect();
            $redirectUrl = (string) $resFree->getRedirectUrl();
            $this->assertStringContainsString('patient/payment?id=', $redirectUrl);

            $aptA = $appointmentModel
                ->where('doctor_id', $doc['doctor_id'])
                ->where('patient_id', $patA['patient_id'])
                ->first();
            $this->assertNotNull($aptA);
            $createdAptIds[] = (int) $aptA['id'];
            $this->assertSame('unpaid', $aptA['status']);

            $payA = $paymentModel->where('appointment_id', $aptA['id'])->first();
            $this->assertNotNull($payA);
            $createdPayIds[] = (int) $payA['id'];

            // 3. Booking slot ganda pada dokter, tanggal, dan jam yang sama ditolak
            $resDouble = $this->withSession($patB['session'])->post('/patient/book_appointment', [
                'doctor_id'        => $doc['doctor_id'],
                'appointment_date' => $doc['date'],
                'time_slot'        => '10:00',
                'reason'           => 'Uji slot ganda',
            ]);
            $resDouble->assertRedirect();
            $resDouble->assertSessionHas('error');
            $this->assertStringContainsString('sudah dipesan', strtolower((string) session()->getFlashdata('error')));
            $this->assertSame(1, $appointmentModel->where('doctor_id', $doc['doctor_id'])->countAllResults());
        } finally {
            if (! empty($createdPayIds)) {
                $paymentModel->delete($createdPayIds);
            }
            if (! empty($createdAptIds)) {
                $appointmentModel->delete($createdAptIds);
            }
            $notifModel->where('id >', $maxNotif)->delete();
            $scheduleModel->delete($doc['schedule_id']);
            $doctorModel->delete($doc['doctor_id']);
            $patientModel->delete([$patA['patient_id'], $patB['patient_id']]);
            $userModel->delete([$doc['doc_user_id'], $patA['user_id'], $patB['user_id']]);
        }
    }

    public function testPaymentTotalIsConsistentAndSubmittedPaymentBecomesWaitingVerification(): void
    {
        helper('icon');

        $userModel        = new \App\Models\UserModel();
        $doctorModel      = new \App\Models\DoctorModel();
        $scheduleModel    = new \App\Models\DoctorScheduleModel();
        $patientModel     = new \App\Models\PatientModel();
        $appointmentModel = new \App\Models\AppointmentModel();
        $paymentModel     = new \App\Models\PaymentModel();
        $notifModel       = new \App\Models\NotificationModel();
        $auditModel       = new \App\Models\AuditLogModel();

        $maxNotif = (int) (($notifModel->selectMax('id')->first()['id']) ?? 0);
        $maxAudit = (int) (($auditModel->selectMax('id')->first()['id']) ?? 0);

        $doc = $this->createDoctorWithSchedule(75000.0);
        $pat = $this->createPatient('pay-consistency');

        $appointmentId = null;
        $paymentId     = null;

        try {
            // Booking konsultasi Rp75.000 -> tersimpan satu nilai Rp77.500 (termasuk ORION_ADMIN_FEE Rp2.500)
            $resBook = $this->withSession($pat['session'])->post('/patient/book_appointment', [
                'doctor_id'        => $doc['doctor_id'],
                'appointment_date' => $doc['date'],
                'time_slot'        => '11:00',
                'reason'           => 'Uji konsistensi total pembayaran',
            ]);
            $resBook->assertRedirect();

            $apt = $appointmentModel->where('patient_id', $pat['patient_id'])->orderBy('id', 'DESC')->first();
            $this->assertNotNull($apt);
            $appointmentId = (int) $apt['id'];

            $pay = $paymentModel->where('appointment_id', $appointmentId)->first();
            $this->assertNotNull($pay);
            $paymentId = (int) $pay['id'];

            $expectedTotal = 75000.0 + ORION_ADMIN_FEE;
            $this->assertSame($expectedTotal, (float) $pay['amount']);
            $this->assertSame('pending', $pay['status']);

            // 1. Halaman pembayaran menampilkan total yang sama
            $payPage = $this->withSession($pat['session'])->get('/patient/payment?id=' . $paymentId);
            $payPage->assertStatus(200);
            $payPage->assertSee('Rp77.500');
            $payPage->assertSee('Rp75.000');
            $payPage->assertSee('Rp2.500');

            // 2. Halaman invoice menampilkan total yang sama
            $invBefore = $this->withSession($pat['session'])->get('/patient/invoice?id=' . $paymentId);
            $invBefore->assertStatus(200);
            $invBefore->assertSee('Rp77.500');

            // 3. Halaman riwayat pembayaran menampilkan total yang sama
            $listBefore = $this->withSession($pat['session'])->get('/patient/payments');
            $listBefore->assertStatus(200);
            $listBefore->assertSee('Rp77.500');

            // 4. Pasien mengirim konfirmasi pembayaran -> berstatus Menunggu Verifikasi (bukan Lunas)
            $submitPay = $this->withSession($pat['session'])->post('/patient/process_payment', [
                'payment_id'     => $paymentId,
                'payment_method' => 'bca_va',
            ]);
            $submitPay->assertRedirectTo('patient/invoice?id=' . $paymentId);
            $submitPay->assertSessionHas('success');

            $payAfter = $paymentModel->find($paymentId);
            $this->assertSame('waiting_verification', $payAfter['status']);
            $this->assertSame($expectedTotal, (float) $payAfter['amount']);

            $invAfter = $this->withSession($pat['session'])->get('/patient/invoice?id=' . $paymentId);
            $invAfter->assertStatus(200);
            $invAfter->assertSee('Menunggu Verifikasi');
            $invAfter->assertSee('Rp77.500');

            $listAfter = $this->withSession($pat['session'])->get('/patient/payments');
            $listAfter->assertStatus(200);
            $listAfter->assertSee('Menunggu Verifikasi');
            $listAfter->assertSee('Rp77.500');
        } finally {
            if ($paymentId !== null) {
                $paymentModel->delete($paymentId);
            }
            if ($appointmentId !== null) {
                $appointmentModel->delete($appointmentId);
            }
            $notifModel->where('id >', $maxNotif)->delete();
            $auditModel->where('id >', $maxAudit)->delete();
            $scheduleModel->delete($doc['schedule_id']);
            $doctorModel->delete($doc['doctor_id']);
            $patientModel->delete($pat['patient_id']);
            $userModel->delete([$doc['doc_user_id'], $pat['user_id']]);
        }
    }

    public function testCheckoutPrescriptionUsesUnitPriceSnapshot(): void
    {
        $userModel         = new \App\Models\UserModel();
        $doctorModel       = new \App\Models\DoctorModel();
        $scheduleModel     = new \App\Models\DoctorScheduleModel();
        $patientModel      = new \App\Models\PatientModel();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $prescriptionModel = new \App\Models\PrescriptionModel();
        $itemModel         = new \App\Models\PrescriptionItemModel();
        $paymentModel      = new \App\Models\PaymentModel();

        $doc = $this->createDoctorWithSchedule(50000.0);
        $pat = $this->createPatient('rx-snap');

        $appointmentId = (int) $appointmentModel->insert([
            'patient_id'       => $pat['patient_id'],
            'doctor_id'        => $doc['doctor_id'],
            'appointment_date' => date('Y-m-d'),
            'time_slot'        => '13:00:00',
            'reason'           => 'Uji checkout snapshot obat',
            'queue_number'     => 'Q-RXS1',
            'status'           => 'completed',
        ]);
        $consultationId = (int) $consultationModel->insert([
            'appointment_id' => $appointmentId,
            'doctor_notes'   => 'Catatan uji resep',
            'diagnosis'      => 'Faringitis Ringan',
            'status'         => 'ended',
        ]);
        $rxId = (int) $prescriptionModel->insert([
            'consultation_id' => $consultationId,
            'status'          => 'issued',
            'notes'           => 'Habiskan sesuai aturan',
        ]);
        // Snapshot berbeda dari ORION_MEDICINE_UNIT_PRICE (15000): 2*12000 + 1*18000 = 42000 (bukan 45000)
        $item1Id = (int) $itemModel->insert([
            'prescription_id' => $rxId,
            'medicine_name'   => 'Amoxicillin 500mg',
            'dosage'          => '500mg',
            'frequency'       => '3x1',
            'duration'        => '5 hari',
            'quantity'        => 2,
            'unit_price'      => 12000.00,
        ]);
        $item2Id = (int) $itemModel->insert([
            'prescription_id' => $rxId,
            'medicine_name'   => 'OBH Sirup',
            'dosage'          => '15ml',
            'frequency'       => '3x1',
            'duration'        => '5 hari',
            'quantity'        => 1,
            'unit_price'      => 18000.00,
        ]);

        $paymentId = null;

        try {
            $resCheckout = $this->withSession($pat['session'])->post('/patient/checkout_prescription', [
                'prescription_id' => $rxId,
            ]);
            $resCheckout->assertRedirect();
            $this->assertStringContainsString('patient/payment?id=', (string) $resCheckout->getRedirectUrl());

            $rxPay = $paymentModel
                ->where('appointment_id', $appointmentId)
                ->where('type', 'prescription')
                ->orderBy('id', 'DESC')
                ->first();
            $this->assertNotNull($rxPay);
            $paymentId = (int) $rxPay['id'];
            $this->assertSame(42000.0, (float) $rxPay['amount']);
            $this->assertSame('pending', $rxPay['status']);

            $payPage = $this->withSession($pat['session'])->get('/patient/payment?id=' . $paymentId);
            $payPage->assertStatus(200);
            $payPage->assertSee('Rp42.000');
        } finally {
            if ($paymentId !== null) {
                $paymentModel->delete($paymentId);
            }
            $itemModel->delete([$item1Id, $item2Id]);
            $prescriptionModel->delete($rxId);
            $consultationModel->delete($consultationId);
            $appointmentModel->delete($appointmentId);
            $scheduleModel->delete($doc['schedule_id']);
            $doctorModel->delete($doc['doctor_id']);
            $patientModel->delete($pat['patient_id']);
            $userModel->delete([$doc['doc_user_id'], $pat['user_id']]);
        }
    }

    public function testMedicalHistoryShowsOwnVitalsAndIsolatesPatientAFromPatientB(): void
    {
        $userModel         = new \App\Models\UserModel();
        $doctorModel       = new \App\Models\DoctorModel();
        $scheduleModel     = new \App\Models\DoctorScheduleModel();
        $patientModel      = new \App\Models\PatientModel();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $recordModel       = new \App\Models\MedicalRecordModel();
        $paymentModel      = new \App\Models\PaymentModel();

        $doc  = $this->createDoctorWithSchedule(50000.0);
        $patA = $this->createPatient('iso-a');
        $patB = $this->createPatient('iso-b');

        $appA = (int) $appointmentModel->insert([
            'patient_id'       => $patA['patient_id'],
            'doctor_id'        => $doc['doctor_id'],
            'appointment_date' => date('Y-m-d'),
            'time_slot'        => '09:00:00',
            'reason'           => 'Keluhan Pasien A',
            'queue_number'     => 'Q-ISA1',
            'status'           => 'completed',
        ]);
        $conA = (int) $consultationModel->insert([
            'appointment_id' => $appA,
            'doctor_notes'   => 'Catatan Medis Pasien A',
            'diagnosis'      => 'Diagnosis Khusus Pasien A',
            'status'         => 'ended',
        ]);
        $recA = (int) $recordModel->insert([
            'patient_id'      => $patA['patient_id'],
            'consultation_id' => $conA,
            'blood_pressure'  => '118/76',
            'weight'          => 62.5,
            'height'          => 170.0,
            'summary'         => 'Ringkasan Rekam Medis Pasien A',
        ]);
        $payA = (int) $paymentModel->insert([
            'appointment_id' => $appA,
            'type'           => 'consultation',
            'amount'         => 52500,
            'payment_method' => 'bca_va',
            'status'         => 'paid',
        ]);

        $appB = (int) $appointmentModel->insert([
            'patient_id'       => $patB['patient_id'],
            'doctor_id'        => $doc['doctor_id'],
            'appointment_date' => date('Y-m-d'),
            'time_slot'        => '10:00:00',
            'reason'           => 'Keluhan Rahasia Pasien B',
            'queue_number'     => 'Q-ISB1',
            'status'           => 'completed',
        ]);
        $conB = (int) $consultationModel->insert([
            'appointment_id' => $appB,
            'doctor_notes'   => 'Catatan Rahasia Pasien B',
            'diagnosis'      => 'Diagnosis Rahasia Pasien B',
            'status'         => 'ended',
        ]);
        $recB = (int) $recordModel->insert([
            'patient_id'      => $patB['patient_id'],
            'consultation_id' => $conB,
            'blood_pressure'  => '148/96',
            'weight'          => 84.0,
            'height'          => 178.0,
            'summary'         => 'Ringkasan Rahasia Pasien B',
        ]);
        $payB = (int) $paymentModel->insert([
            'appointment_id' => $appB,
            'type'           => 'consultation',
            'amount'         => 89500,
            'payment_method' => 'gopay',
            'status'         => 'paid',
        ]);

        try {
            // 1. Pasien A melihat riwayat & detail rekam medis miliknya beserta tanda vital
            $histA = $this->withSession($patA['session'])->get('/patient/history');
            $histA->assertStatus(200);
            $histBodyA = $histA->getBody();
            $this->assertStringContainsString('118/76', $histBodyA);
            $this->assertStringContainsString('62.5', $histBodyA);
            $this->assertStringContainsString('170', $histBodyA);
            $this->assertStringContainsString('Ringkasan Rekam Medis Pasien A', $histBodyA);
            // Tidak membocorkan data Pasien B
            $this->assertStringNotContainsString('148/96', $histBodyA);
            $this->assertStringNotContainsString('Diagnosis Rahasia Pasien B', $histBodyA);
            $this->assertStringNotContainsString('Ringkasan Rahasia Pasien B', $histBodyA);

            $detailA = $this->withSession($patA['session'])->get('/patient/historyDetail?id=' . $appA);
            $detailA->assertStatus(200);
            $detailBodyA = $detailA->getBody();
            $this->assertStringContainsString('118/76', $detailBodyA);
            $this->assertStringContainsString('62.5', $detailBodyA);
            $this->assertStringContainsString('170', $detailBodyA);
            $this->assertStringContainsString('Diagnosis Khusus Pasien A', $detailBodyA);

            // 2. Isolasi: Pasien A tidak bisa membuka invoice Pasien B
            $invOther = $this->withSession($patA['session'])->get('/patient/invoice?id=' . $payB);
            $invOther->assertRedirectTo('patient/payments');
            $invOther->assertSessionHas('error');
            $this->assertStringNotContainsString('Rp89.500', (string) $invOther->response()->getBody());

            // 3. Isolasi: Pasien A tidak bisa membuka detail rekam medis Pasien B
            $detailOther = $this->withSession($patA['session'])->get('/patient/historyDetail?id=' . $appB);
            $detailOther->assertRedirectTo('patient/history');
            $detailOther->assertSessionHas('error');
            $this->assertStringNotContainsString('148/96', (string) $detailOther->response()->getBody());
            $this->assertStringNotContainsString('Diagnosis Rahasia Pasien B', (string) $detailOther->response()->getBody());
        } finally {
            $paymentModel->delete([$payA, $payB]);
            $recordModel->delete([$recA, $recB]);
            $consultationModel->delete([$conA, $conB]);
            $appointmentModel->delete([$appA, $appB]);
            $scheduleModel->delete($doc['schedule_id']);
            $doctorModel->delete($doc['doctor_id']);
            $patientModel->delete([$patA['patient_id'], $patB['patient_id']]);
            $userModel->delete([$doc['doc_user_id'], $patA['user_id'], $patB['user_id']]);
        }
    }
}
