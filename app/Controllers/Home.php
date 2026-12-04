<?php namespace App\Controllers;

use App\Models\DoctorModel;
use App\Models\DoctorScheduleModel;
use App\Models\PatientModel;
use App\Models\AppointmentModel;
use Throwable;

class Home extends BaseController
{
    public function index()
    {
        $session = session();
        if ($session->get('isLoggedIn')) {
            $role = $session->get('role');
            $routes = ['doctor' => '/doctor', 'farmasi' => '/pharmacy', 'admin' => '/admin'];
            return redirect()->to($routes[$role] ?? '/patient');
        }

        $stats = [
            'verified_doctors'  => 0,
            'registered_patients' => 0,
            'active_specializations' => 0,
            'total_consultations' => 0,
        ];
        $featuredDoctors = [];

        try {
            $doctorModel = new DoctorModel();
            $patientModel = new PatientModel();
            $appointmentModel = new AppointmentModel();
            $scheduleModel = new DoctorScheduleModel();

            $verifiedDoctors = $doctorModel
                ->select('doctors.*, users.name')
                ->join('users', 'users.id = doctors.user_id')
                ->where('doctors.is_verified', 1)
                ->orderBy('doctors.status', 'ASC') // online comes before offline/busy alphabetically? Wait: busy, offline, online -> sort in PHP below
                ->findAll();

            // Sort online doctors first
            usort($verifiedDoctors, static function ($a, $b) {
                $aOn = ($a['status'] ?? '') === 'online' ? 0 : 1;
                $bOn = ($b['status'] ?? '') === 'online' ? 0 : 1;
                return $aOn <=> $bOn ?: ((int) $b['experience_years'] <=> (int) $a['experience_years']);
            });

            $schedules = $scheduleModel->where('is_active', 1)->findAll();
            $scheduleByDoc = [];
            $activeDayOrder = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6, 'Minggu' => 7];
            $activeDaysMap = [];
            $earliestStart = null;
            $latestEnd = null;
            foreach ($schedules as $s) {
                $scheduleByDoc[$s['doctor_id']][] = $s;
                $day = (string) ($s['day_of_week'] ?? '');
                if (isset($activeDayOrder[$day])) {
                    $activeDaysMap[$activeDayOrder[$day]] = $day;
                }
                if (!empty($s['start_time']) && ($earliestStart === null || $s['start_time'] < $earliestStart)) {
                    $earliestStart = $s['start_time'];
                }
                if (!empty($s['end_time']) && ($latestEnd === null || $s['end_time'] > $latestEnd)) {
                    $latestEnd = $s['end_time'];
                }
            }

            $clinicScheduleSummary = 'Senin–Jumat, 08:00–17:00 WIB';
            if (!empty($activeDaysMap) && $earliestStart && $latestEnd) {
                ksort($activeDaysMap);
                $daysList = array_values($activeDaysMap);
                $dayRange = count($daysList) > 1
                    ? $daysList[0] . '–' . $daysList[count($daysList) - 1]
                    : $daysList[0];
                $clinicScheduleSummary = $dayRange . ', ' . date('H:i', strtotime($earliestStart)) . '–' . date('H:i', strtotime($latestEnd)) . ' WIB';
            }

            $specSet = [];
            foreach ($verifiedDoctors as &$doc) {
                $doc['schedules'] = $scheduleByDoc[$doc['id']] ?? [];
                if (!empty($doc['specialization'])) {
                    $specSet[$doc['specialization']] = true;
                }
            }
            unset($doc);

            $stats['verified_doctors'] = count($verifiedDoctors);
            $stats['active_specializations'] = count($specSet);
            $stats['registered_patients'] = $patientModel->countAllResults();
            $stats['total_consultations'] = $appointmentModel
                ->whereIn('status', ['confirmed', 'completed'])
                ->countAllResults();

            $featuredDoctors = array_slice($verifiedDoctors, 0, 3);
        } catch (Throwable $e) {
            log_message('warning', 'Landing page database stats unavailable: {msg}', ['msg' => $e->getMessage()]);
            $clinicScheduleSummary = 'Senin–Jumat, 08:00–17:00 WIB';
        }

        return view('landing', [
            'stats'                 => $stats,
            'featuredDoctors'       => $featuredDoctors,
            'clinicScheduleSummary' => $clinicScheduleSummary ?? 'Senin–Jumat, 08:00–17:00 WIB',
        ]);
    }

    public function mitra()
    {
        return view('mitra');
    }
}
