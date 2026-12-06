<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PatientModel;
use App\Models\DoctorModel;
use App\Models\AppointmentModel;
use App\Models\PaymentModel;
use App\Models\SpecializationModel;
use App\Models\AuditLogModel;
use Throwable;

class Admin extends BaseController
{
    private function logAction(string $action, string $details = ''): void
    {
        try {
            $logModel = new AuditLogModel();
            $logModel->insert([
                'user_id'    => session()->get('user_id'),
                'action'     => $action,
                'details'    => $details,
                'ip_address' => $this->request->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (Throwable $e) {
            log_message('warning', 'Audit log failed: {msg}', ['msg' => $e->getMessage()]);
        }
    }

    public function index()
    {
        $userModel = new UserModel();
        $patientModel = new PatientModel();
        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();
        $paymentModel = new PaymentModel();

        $totalUsers = $userModel->countAllResults();
        $totalPatients = $patientModel->countAllResults();
        $totalDoctors = $doctorModel->countAllResults();

        $totalAppointments = $appointmentModel->where('status', 'completed')->countAllResults();

        $today = date('Y-m-d');
        $todayAppointmentsCount = (new AppointmentModel())
            ->where('appointment_date', $today)
            ->where('status !=', 'cancelled')
            ->countAllResults();
        $pendingPaymentsCount = (new PaymentModel())
            ->where('status', 'waiting_verification')
            ->countAllResults();
        $unverifiedDoctorsCount = (new DoctorModel())
            ->where('is_verified', 0)
            ->countAllResults();

        // Membaca langsung total tersimpan pada kolom payments.amount (sudah mencakup biaya admin)
        $revRow = (new PaymentModel())
            ->selectSum('amount', 'total_revenue')
            ->where('status', 'paid')
            ->first();
        $totalRevenue = (float) ($revRow['total_revenue'] ?? 0);

        $recentTransactions = $paymentModel
            ->select('payments.*, users.name as patient_name')
            ->join('appointments', 'appointments.id = payments.appointment_id')
            ->join('patients', 'patients.id = appointments.patient_id')
            ->join('users', 'users.id = patients.user_id')
            ->orderBy('payments.created_at', 'DESC')
            ->limit(5)
            ->findAll();

        return view('admin/dashboard', [
            'title'                  => 'Dashboard Admin - Orion Clinic',
            'totalUsers'             => $totalUsers,
            'totalPatients'          => $totalPatients,
            'totalDoctors'           => $totalDoctors,
            'totalAppointments'      => $totalAppointments,
            'todayAppointmentsCount' => $todayAppointmentsCount,
            'pendingPaymentsCount'   => $pendingPaymentsCount,
            'unverifiedDoctorsCount' => $unverifiedDoctorsCount,
            'totalRevenue'           => $totalRevenue,
            'recentTransactions'     => $recentTransactions,
        ]);
    }

    public function users()
    {
        $userModel = new UserModel();
        $users = $userModel->orderBy('created_at', 'DESC')->findAll();

        return view('admin/users', [
            'title' => 'Manajemen Pengguna - Orion Clinic',
            'users' => $users,
        ]);
    }

    public function transactions()
    {
        $paymentModel = new PaymentModel();

        $transactions = $paymentModel
            ->select('payments.*, users.name as patient_name, doc_users.name as doctor_name')
            ->join('appointments', 'appointments.id = payments.appointment_id')
            ->join('patients', 'patients.id = appointments.patient_id')
            ->join('users', 'users.id = patients.user_id')
            ->join('doctors', 'doctors.id = appointments.doctor_id')
            ->join('users as doc_users', 'doc_users.id = doctors.user_id')
            ->orderBy('payments.created_at', 'DESC')
            ->findAll();

        return view('admin/transactions', [
            'title'        => 'Laporan Keuangan - Orion Clinic',
            'transactions' => $transactions,
        ]);
    }

    public function doctors()
    {
        $doctorModel = new DoctorModel();
        $doctors = $doctorModel
            ->select('doctors.*, users.name, users.email, users.phone')
            ->join('users', 'users.id = doctors.user_id')
            ->orderBy('doctors.created_at', 'DESC')
            ->findAll();

        $specModel = new SpecializationModel();
        $specializations = $specModel->orderBy('name', 'ASC')->findAll();

        return view('admin/doctors', [
            'title'           => 'Kelola Dokter - Orion Clinic',
            'doctors'         => $doctors,
            'specializations' => $specializations,
        ]);
    }

    public function addDoctor()
    {
        $userModel = new UserModel();
        $doctorModel = new DoctorModel();

        $name           = trim((string) $this->request->getPost('name'));
        $email          = trim((string) $this->request->getPost('email'));
        $phoneRaw       = trim((string) $this->request->getPost('phone'));
        $phone          = preg_replace('/[^0-9]/', '', $phoneRaw);
        $password        = (string) $this->request->getPost('password');
        $passwordConfirm = (string) $this->request->getPost('password_confirm');
        $specialization  = trim((string) $this->request->getPost('specialization'));
        $experience      = (int) ($this->request->getPost('experience_years') ?: 0);
        $str             = trim((string) $this->request->getPost('str_number'));
        $sip             = trim((string) $this->request->getPost('sip_number'));
        $fee             = (float) ($this->request->getPost('consultation_fee') ?: 0);

        if ($name === '' || $email === '' || $specialization === '') {
            return redirect()->to('admin/doctors')->withInput()->with('error', 'Nama, email, dan spesialisasi dokter wajib diisi.');
        }

        if (mb_strlen($password) < 8) {
            return redirect()->to('admin/doctors')->withInput()->with('error', 'Kata sandi dokter minimal 8 karakter.');
        }

        if ($passwordConfirm === '') {
            return redirect()->to('admin/doctors')->withInput()->with('error', 'Konfirmasi kata sandi wajib diisi.');
        }

        if ($password !== $passwordConfirm) {
            return redirect()->to('admin/doctors')->withInput()->with('error', 'Konfirmasi kata sandi tidak sama dengan kata sandi.');
        }

        if (strlen($phone) < 10 || strlen($phone) > 15) {
            return redirect()->to('admin/doctors')->withInput()->with('error', 'Nomor telepon harus berupa angka 10 sampai 15 digit.');
        }

        if ($userModel->where('email', $email)->first()) {
            return redirect()->to('admin/doctors')->withInput()->with('error', 'Email tersebut sudah terdaftar di sistem.');
        }

        try {
            $db = \Config\Database::connect();
            $db->transStart();

            $userId = $userModel->insert([
                'name'     => $name,
                'email'    => $email,
                'phone'    => $phone,
                'password' => $password,
                'role'     => 'doctor',
            ]);

            if (!$userId) {
                $db->transRollback();
                $err = implode(' ', $userModel->errors());
                return redirect()->back()->withInput()->with('error', $err ?: 'Gagal membuat akun dokter.');
            }

            $doctorId = $doctorModel->insert([
                'user_id'          => (int) $userId,
                'specialization'   => $specialization,
                'experience_years' => max(0, $experience),
                'str_number'       => $str !== '' ? $str : null,
                'sip_number'       => $sip !== '' ? $sip : null,
                'consultation_fee' => max(0, $fee),
                'is_verified'      => 1,
                'status'           => 'offline',
            ]);

            if (!$doctorId) {
                $db->transRollback();
                $err = implode(' ', $doctorModel->errors());
                return redirect()->back()->withInput()->with('error', $err ?: 'Gagal menyimpan profil dokter.');
            }

            $db->transComplete();

            if (!$db->transStatus()) {
                return redirect()->back()->withInput()->with('error', 'Transaksi database gagal saat membuat akun dokter.');
            }

            $this->logAction('Tambah Dokter', "Admin menambahkan akun dokter baru: {$name} ({$email}).");

            return redirect()->to('admin/doctors')->with('success', "Akun dokter {$name} berhasil dibuat.");
        } catch (Throwable $e) {
            log_message('error', 'Admin::addDoctor error: {msg}', ['msg' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan akun dokter. Silakan periksa kembali data Anda.');
        }
    }

    public function verifyTransaction()
    {
        $paymentId = $this->request->getPost('payment_id');
        $status = (string) $this->request->getPost('status');
        $reason = trim((string) $this->request->getPost('reason'));

        if (!in_array($status, ['paid', 'failed'], true)) {
            return redirect()->back()->with('error', 'Status transaksi tidak valid.');
        }

        $paymentModel = new PaymentModel();
        $payment = $paymentModel->find($paymentId);
        if (!$payment) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }

        if ($status === 'failed') {
            if (mb_strlen($reason) < 3) {
                return redirect()->back()->with('error', 'Alasan penolakan wajib diisi minimal 3 karakter.');
            }
            if (mb_strlen($reason) > 500) {
                return redirect()->back()->with('error', 'Alasan penolakan maksimal 500 karakter.');
            }
        } elseif ($reason !== '' && mb_strlen($reason) > 500) {
            return redirect()->back()->with('error', 'Catatan verifikasi maksimal 500 karakter.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $paymentModel->update($paymentId, [
            'status'            => $status,
            'payment_date'      => $status === 'paid' ? ($payment['payment_date'] ?: date('Y-m-d H:i:s')) : $payment['payment_date'],
            'verification_note' => $reason !== '' ? $reason : null,
        ]);

        $appointmentModel = new AppointmentModel();
        $appointment = $appointmentModel->find($payment['appointment_id']);
        $patientModel = new PatientModel();
        $patient = $appointment ? $patientModel->find($appointment['patient_id']) : null;
        $notificationModel = new \App\Models\NotificationModel();

        $isPrescription = ($payment['type'] ?? 'consultation') === 'prescription';
        $anomalyMsg = null;

        if ($appointment && $status === 'paid') {
            $noteSuffix = $reason !== '' ? " Catatan verifikasi: {$reason}" : '';

            if ($isPrescription) {
                $consultation = (new \App\Models\ConsultationModel())->where('appointment_id', $appointment['id'])->first();
                if ($consultation) {
                    $rxModel = new \App\Models\PrescriptionModel();
                    $rx = $rxModel->where('consultation_id', $consultation['id'])
                        ->where('status', 'issued')
                        ->orderBy('id', 'DESC')
                        ->first();
                    if ($rx) {
                        $rxModel->update($rx['id'], ['status' => 'redeemed']);
                        $this->logAction('Tebus Obat', "Resep #{$rx['id']} masuk antrean farmasi setelah transaksi #{$paymentId} diverifikasi Lunas.");
                    }
                }
                if ($patient) {
                    $notificationModel->insert([
                        'user_id'    => $patient['user_id'],
                        'title'      => 'Pembayaran Resep Lunas',
                        'message'    => 'Pembayaran resep obat Anda telah diverifikasi Lunas oleh admin. Pesanan telah masuk antrean farmasi klinik.' . $noteSuffix,
                        'type'       => 'prescription',
                        'is_read'    => 0,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            } else {
                if (strtolower((string) ($appointment['status'] ?? '')) === 'unpaid') {
                    $appointmentModel->update($appointment['id'], ['status' => 'pending']);
                }
                if ($patient) {
                    $notificationModel->insert([
                        'user_id'    => $patient['user_id'],
                        'title'      => 'Pembayaran Konsultasi Lunas',
                        'message'    => 'Pembayaran konsultasi Anda telah diverifikasi Lunas oleh admin. Menunggu dokter menerima sesi Anda.' . $noteSuffix,
                        'type'       => 'consultation',
                        'is_read'    => 0,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }
                $doctor = (new DoctorModel())->find($appointment['doctor_id']);
                if ($doctor) {
                    $notificationModel->insert([
                        'user_id'    => $doctor['user_id'],
                        'title'      => 'Permintaan Konsultasi Baru',
                        'message'    => 'Pembayaran pasien telah diverifikasi Lunas dan permintaan konsultasi menunggu persetujuan Anda.',
                        'type'       => 'consultation',
                        'is_read'    => 0,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        } elseif ($appointment && $status === 'failed') {
            $aptStatus = strtolower((string) ($appointment['status'] ?? ''));

            if (!$isPrescription) {
                if ($aptStatus === 'unpaid') {
                    $appointmentModel->update($appointment['id'], ['status' => 'cancelled']);
                } elseif (in_array($aptStatus, ['pending', 'confirmed', 'completed'], true)) {
                    $anomalyMsg = "Anomali: janji temu #{$appointment['id']} sudah berstatus {$aptStatus} sehingga tidak dibatalkan otomatis.";
                    log_message('warning', 'Admin::verifyTransaction anomaly on payment #{pid}: {msg}', [
                        'pid' => $paymentId,
                        'msg' => $anomalyMsg,
                    ]);
                }
            }

            if ($patient) {
                if ($isPrescription) {
                    $notificationModel->insert([
                        'user_id'    => $patient['user_id'],
                        'title'      => 'Pembayaran Resep Ditolak',
                        'message'    => "Pembayaran resep #{$paymentId} ditolak oleh admin. Alasan penolakan: {$reason}. Silakan ajukan penebusan ulang melalui menu Resep & Obat.",
                        'type'       => 'prescription',
                        'is_read'    => 0,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                } else {
                    $guidance = $aptStatus === 'unpaid'
                        ? 'Janji temu terkait telah dibatalkan, silakan buat janji temu baru melalui menu Konsultasi.'
                        : 'Silakan hubungi admin klinik untuk tindak lanjut.';
                    $notificationModel->insert([
                        'user_id'    => $patient['user_id'],
                        'title'      => 'Pembayaran Ditolak',
                        'message'    => "Pembayaran #{$paymentId} ditolak oleh admin. Alasan penolakan: {$reason}. {$guidance}",
                        'type'       => 'payment',
                        'is_read'    => 0,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        }

        $db->transComplete();

        $statusLabel = $status === 'paid' ? 'Lunas' : 'Gagal';
        if ($status === 'paid') {
            $auditDetail = "Admin mengubah status transaksi #{$paymentId} menjadi {$statusLabel}." . ($reason !== '' ? " Catatan verifikasi: {$reason}" : '');
        } else {
            $auditDetail = "Admin mengubah status transaksi #{$paymentId} menjadi {$statusLabel}. Alasan penolakan: {$reason}" . ($anomalyMsg ? " ({$anomalyMsg})" : '');
        }
        $this->logAction('Verifikasi Transaksi', $auditDetail);

        $flashMsg = "Status transaksi berhasil diubah menjadi {$statusLabel}." . ($anomalyMsg ? " Perhatian: {$anomalyMsg}" : '');
        return redirect()->back()->with('success', $flashMsg);
    }

    public function verifyDoctor()
    {
        $doctorId = $this->request->getPost('doctor_id');
        $doctorModel = new DoctorModel();

        $doctor = $doctorModel->select('doctors.*, users.name')
            ->join('users', 'users.id = doctors.user_id')
            ->where('doctors.id', $doctorId)
            ->first();

        if ($doctor) {
            $newStatus = $doctor['is_verified'] ? 0 : 1;
            $doctorModel->update($doctorId, ['is_verified' => $newStatus]);

            $statusText = $newStatus ? 'Terverifikasi' : 'Dicabut Verifikasinya';
            $docName = $doctor['name'] ?? ("ID #{$doctorId}");
            $this->logAction('Ubah Verifikasi Dokter', "Admin mengubah status verifikasi {$docName} menjadi {$statusText}.");

            return redirect()->back()->with('success', "Status verifikasi {$docName} berhasil diubah menjadi {$statusText}.");
        }

        return redirect()->back()->with('error', 'Dokter tidak ditemukan.');
    }

    public function patients()
    {
        $patientModel = new PatientModel();
        $patients = $patientModel
            ->select('patients.*, users.name, users.email, users.phone')
            ->join('users', 'users.id = patients.user_id')
            ->orderBy('patients.created_at', 'DESC')
            ->findAll();

        return view('admin/patients', [
            'title'    => 'Kelola Pasien - Orion Clinic',
            'patients' => $patients,
        ]);
    }

    public function patientDetail($id)
    {
        $patientModel = new PatientModel();
        $patient = $patientModel
            ->select('patients.*, users.name, users.email, users.phone, users.created_at as user_created_at')
            ->join('users', 'users.id = patients.user_id')
            ->where('patients.id', $id)
            ->first();

        if (!$patient) {
            return redirect()->to('admin/patients')->with('error', 'Pasien tidak ditemukan.');
        }

        $appointmentModel = new AppointmentModel();
        $history = $appointmentModel
            ->select('appointments.*, users.name as doctor_name, doctors.specialization, consultations.diagnosis, consultations.follow_up, consultations.status as consultation_status, medical_records.blood_pressure, medical_records.weight, medical_records.height, medical_records.summary as medical_summary')
            ->join('doctors', 'doctors.id = appointments.doctor_id')
            ->join('users', 'users.id = doctors.user_id')
            ->join('consultations', 'consultations.appointment_id = appointments.id', 'left')
            ->join('medical_records', 'medical_records.consultation_id = consultations.id', 'left')
            ->where('appointments.patient_id', $id)
            ->orderBy('appointment_date', 'DESC')
            ->orderBy('time_slot', 'DESC')
            ->findAll();

        return view('admin/patient_detail', [
            'title'   => 'Detail Pasien - Orion Clinic',
            'patient' => $patient,
            'history' => $history,
        ]);
    }

    public function specializations()
    {
        $specModel = new SpecializationModel();
        $specializations = $specModel->orderBy('name', 'ASC')->findAll();

        return view('admin/specializations', [
            'title'           => 'Kelola Spesialisasi - Orion Clinic',
            'specializations' => $specializations,
        ]);
    }

    public function addSpecialization()
    {
        $name = trim((string) $this->request->getPost('name'));

        if ($name !== '') {
            $specModel = new SpecializationModel();
            if ($specModel->where('name', $name)->first()) {
                return redirect()->back()->with('error', "Spesialisasi \"{$name}\" sudah ada.");
            }
            $specModel->insert(['name' => $name]);

            $this->logAction('Tambah Spesialisasi', "Admin menambahkan spesialisasi baru: {$name}.");

            return redirect()->back()->with('success', "Spesialisasi \"{$name}\" berhasil ditambahkan.");
        }

        return redirect()->back()->with('error', 'Nama spesialisasi tidak boleh kosong.');
    }

    public function logs()
    {
        // Finding #11: Tidak mencatat buka halaman; sediakan filter pencarian, jenis aksi, role, & rentang tanggal
        $q        = trim((string) $this->request->getGet('q'));
        $action   = trim((string) $this->request->getGet('action'));
        $role     = trim((string) $this->request->getGet('role'));
        $dateFrom = trim((string) $this->request->getGet('date_from'));
        $dateTo   = trim((string) $this->request->getGet('date_to'));

        $logModel = new AuditLogModel();
        $builder = $logModel
            ->select('audit_logs.*, users.name as user_name, users.role as user_role')
            ->join('users', 'users.id = audit_logs.user_id', 'left')
            ->notLike('audit_logs.action', 'View ', 'after');

        if ($q !== '') {
            $builder->groupStart()
                ->like('audit_logs.action', $q)
                ->orLike('audit_logs.details', $q)
                ->orLike('users.name', $q)
                ->orLike('audit_logs.ip_address', $q)
            ->groupEnd();
        }

        if ($action !== '') {
            if ($action === 'login') {
                $builder->like('audit_logs.action', 'Login');
            } elseif ($action === 'create') {
                $builder->groupStart()
                    ->like('audit_logs.action', 'Tambah')
                    ->orLike('audit_logs.action', 'Add')
                    ->orLike('audit_logs.action', 'Registrasi')
                ->groupEnd();
            } elseif ($action === 'update') {
                $builder->groupStart()
                    ->like('audit_logs.action', 'Ubah')
                    ->orLike('audit_logs.action', 'Verifikasi')
                    ->orLike('audit_logs.action', 'Verify')
                    ->orLike('audit_logs.action', 'Tebus')
                ->groupEnd();
            } elseif ($action === 'delete') {
                $builder->groupStart()
                    ->like('audit_logs.action', 'Hapus')
                    ->orLike('audit_logs.action', 'Delete')
                ->groupEnd();
            } else {
                $builder->where('audit_logs.action', $action);
            }
        }

        if ($role !== '') {
            $builder->where('users.role', $role);
        }

        if ($dateFrom !== '') {
            $builder->where('DATE(audit_logs.created_at) >=', $dateFrom);
        }

        if ($dateTo !== '') {
            $builder->where('DATE(audit_logs.created_at) <=', $dateTo);
        }

        $logs = $builder
            ->orderBy('audit_logs.created_at', 'DESC')
            ->limit(150)
            ->findAll();

        return view('admin/logs', [
            'title'   => 'Audit Log Aktivitas - Orion Clinic',
            'logs'    => $logs,
            'filters' => [
                'q'         => $q,
                'action'    => $action,
                'role'      => $role,
                'date_from' => $dateFrom,
                'date_to'   => $dateTo,
            ],
        ]);
    }
}
