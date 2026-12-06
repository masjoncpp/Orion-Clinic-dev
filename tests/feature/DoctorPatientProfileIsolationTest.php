<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class DoctorPatientProfileIsolationTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh = false;

    private function ensureFixtureEntities(): array
    {
        $userModel    = new \App\Models\UserModel();
        $doctorModel  = new \App\Models\DoctorModel();
        $patientModel = new \App\Models\PatientModel();

        $admin = $userModel->where('email', 'iso-admin@example.com')->first();
        $adminUserId = $admin ? (int) $admin['id'] : (int) $userModel->insert([
            'name'     => 'Admin Isolasi Uji',
            'email'    => 'iso-admin@example.com',
            'phone'    => '081222222101',
            'password' => 'secret123',
            'role'     => 'admin',
        ]);

        $doc1User = $userModel->where('email', 'iso-doc1@example.com')->first();
        $doc1UserId = $doc1User ? (int) $doc1User['id'] : (int) $userModel->insert([
            'name'     => 'dr. Isolasi Satu',
            'email'    => 'iso-doc1@example.com',
            'phone'    => '081222222102',
            'password' => 'secret123',
            'role'     => 'doctor',
        ]);
        $doc1 = $doctorModel->where('user_id', $doc1UserId)->first();
        $doc1Id = $doc1 ? (int) $doc1['id'] : (int) $doctorModel->insert([
            'user_id'          => $doc1UserId,
            'specialization'   => 'Dokter Umum',
            'consultation_fee' => 50000,
            'is_verified'      => 1,
            'status'           => 'offline',
        ]);

        $doc2User = $userModel->where('email', 'iso-doc2@example.com')->first();
        $doc2UserId = $doc2User ? (int) $doc2User['id'] : (int) $userModel->insert([
            'name'     => 'dr. Isolasi Dua',
            'email'    => 'iso-doc2@example.com',
            'phone'    => '081222222103',
            'password' => 'secret123',
            'role'     => 'doctor',
        ]);
        $doc2 = $doctorModel->where('user_id', $doc2UserId)->first();
        $doc2Id = $doc2 ? (int) $doc2['id'] : (int) $doctorModel->insert([
            'user_id'          => $doc2UserId,
            'specialization'   => 'Spesialis Anak',
            'consultation_fee' => 100000,
            'is_verified'      => 1,
            'status'           => 'offline',
        ]);

        $patUser = $userModel->where('email', 'iso-pat@example.com')->first();
        $patUserId = $patUser ? (int) $patUser['id'] : (int) $userModel->insert([
            'name'     => 'Pasien Isolasi Uji',
            'email'    => 'iso-pat@example.com',
            'phone'    => '081222222104',
            'password' => 'secret123',
            'role'     => 'patient',
        ]);
        $patient = $patientModel->where('user_id', $patUserId)->first();
        $patientId = $patient ? (int) $patient['id'] : (int) $patientModel->insert([
            'user_id' => $patUserId,
            'gender'  => 'male',
        ]);

        return [
            'admin_user_id' => $adminUserId,
            'doc1_user_id'  => $doc1UserId,
            'doc1_id'       => $doc1Id,
            'doc2_user_id'  => $doc2UserId,
            'doc2_id'       => $doc2Id,
            'patient_id'    => $patientId,
        ];
    }

    public function testDoctorOnlySeesOwnVisitsAndDiagnosisWhileAdminSeesAll(): void
    {
        $fx                = $this->ensureFixtureEntities();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $recordModel       = new \App\Models\MedicalRecordModel();

        $app1Id = (int) $appointmentModel->insert([
            'patient_id'       => $fx['patient_id'],
            'doctor_id'        => $fx['doc1_id'],
            'appointment_date' => '2026-12-10',
            'time_slot'        => '09:00:00',
            'reason'           => 'Keluhan Dokter Satu',
            'queue_number'     => 'Q-ISO1',
            'status'           => 'completed',
        ]);
        $con1Id = (int) $consultationModel->insert([
            'appointment_id' => $app1Id,
            'doctor_notes'   => 'Catatan Dokter Satu',
            'diagnosis'      => 'Diagnosis Dokter Satu',
            'follow_up'      => 'Kontrol Satu',
            'status'         => 'ended',
        ]);
        $rec1Id = (int) $recordModel->insert([
            'patient_id'      => $fx['patient_id'],
            'consultation_id' => $con1Id,
            'blood_pressure'  => '115/75',
            'weight'          => 64.5,
            'height'          => 168.0,
            'summary'         => 'Ringkasan Dokter Satu',
        ]);

        $app2Id = (int) $appointmentModel->insert([
            'patient_id'       => $fx['patient_id'],
            'doctor_id'        => $fx['doc2_id'],
            'appointment_date' => '2026-12-11',
            'time_slot'        => '10:00:00',
            'reason'           => 'Keluhan Dokter Dua',
            'queue_number'     => 'Q-ISO2',
            'status'           => 'completed',
        ]);
        $con2Id = (int) $consultationModel->insert([
            'appointment_id' => $app2Id,
            'doctor_notes'   => 'Catatan Dokter Dua',
            'diagnosis'      => 'Diagnosis Dokter Dua',
            'follow_up'      => 'Kontrol Dua',
            'status'         => 'ended',
        ]);
        $rec2Id = (int) $recordModel->insert([
            'patient_id'      => $fx['patient_id'],
            'consultation_id' => $con2Id,
            'blood_pressure'  => '142/92',
            'weight'          => 66.0,
            'height'          => 168.0,
            'summary'         => 'Ringkasan Dokter Dua',
        ]);

        try {
            $doc1Session = [
                'user_id'    => $fx['doc1_user_id'],
                'name'       => 'dr. Isolasi Satu',
                'role'       => 'doctor',
                'isLoggedIn' => true,
            ];
            $doc2Session = [
                'user_id'    => $fx['doc2_user_id'],
                'name'       => 'dr. Isolasi Dua',
                'role'       => 'doctor',
                'isLoggedIn' => true,
            ];
            $adminSession = [
                'user_id'    => $fx['admin_user_id'],
                'name'       => 'Admin Isolasi Uji',
                'role'       => 'admin',
                'isLoggedIn' => true,
            ];

            $resDoc1 = $this->withSession($doc1Session)->get('/doctor/patient_profile/' . $fx['patient_id']);
            $resDoc1->assertStatus(200);
            $body1 = $resDoc1->getBody();
            $this->assertStringContainsString('1 Kunjungan', $body1);
            $this->assertStringContainsString('dr. Isolasi Satu', $body1);
            $this->assertStringContainsString('Diagnosis Dokter Satu', $body1);
            $this->assertStringContainsString('115/75', $body1);
            $this->assertStringContainsString('Ringkasan Dokter Satu', $body1);
            $this->assertStringNotContainsString('dr. Isolasi Dua', $body1);
            $this->assertStringNotContainsString('Diagnosis Dokter Dua', $body1);
            $this->assertStringNotContainsString('142/92', $body1);
            $this->assertStringNotContainsString('Ringkasan Dokter Dua', $body1);

            $resDoc2 = $this->withSession($doc2Session)->get('/doctor/patient_profile/' . $fx['patient_id']);
            $resDoc2->assertStatus(200);
            $body2 = $resDoc2->getBody();
            $this->assertStringContainsString('1 Kunjungan', $body2);
            $this->assertStringContainsString('dr. Isolasi Dua', $body2);
            $this->assertStringContainsString('Diagnosis Dokter Dua', $body2);
            $this->assertStringContainsString('142/92', $body2);
            $this->assertStringContainsString('Ringkasan Dokter Dua', $body2);
            $this->assertStringNotContainsString('dr. Isolasi Satu', $body2);
            $this->assertStringNotContainsString('Diagnosis Dokter Satu', $body2);
            $this->assertStringNotContainsString('115/75', $body2);
            $this->assertStringNotContainsString('Ringkasan Dokter Satu', $body2);

            $resAdmin = $this->withSession($adminSession)->get('/admin/patients/detail/' . $fx['patient_id']);
            $resAdmin->assertStatus(200);
            $bodyAdmin = $resAdmin->getBody();
            $this->assertStringContainsString('2 Kunjungan', $bodyAdmin);
            $this->assertStringContainsString('dr. Isolasi Satu', $bodyAdmin);
            $this->assertStringContainsString('Diagnosis Dokter Satu', $bodyAdmin);
            $this->assertStringContainsString('115/75', $bodyAdmin);
            $this->assertStringContainsString('dr. Isolasi Dua', $bodyAdmin);
            $this->assertStringContainsString('Diagnosis Dokter Dua', $bodyAdmin);
            $this->assertStringContainsString('142/92', $bodyAdmin);
        } finally {
            $recordModel->delete([$rec1Id, $rec2Id]);
            $consultationModel->delete([$con1Id, $con2Id]);
            $appointmentModel->delete([$app1Id, $app2Id]);
        }
    }
}
