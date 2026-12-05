<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class LandingDoctorStatusTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh = false;

    public function testOpeningLandingPageDoesNotChangeDoctorStatuses(): void
    {
        $doctorModel = new \App\Models\DoctorModel();
        $doctorsBefore = $doctorModel->orderBy('id', 'ASC')->findAll();

        $this->assertNotEmpty($doctorsBefore, 'Minimal satu dokter harus tersedia di database.');

        $targetDoctorId = null;
        $originalStatus = null;

        foreach ($doctorsBefore as $doc) {
            if (($doc['status'] ?? '') === 'online') {
                $targetDoctorId = (int) $doc['id'];
                break;
            }
        }

        if ($targetDoctorId === null) {
            $targetDoctorId = (int) $doctorsBefore[0]['id'];
            $originalStatus = (string) ($doctorsBefore[0]['status'] ?? 'offline');
            $doctorModel->update($targetDoctorId, ['status' => 'online']);
        }

        try {
            $expectedStatuses = [];
            foreach ($doctorModel->orderBy('id', 'ASC')->findAll() as $doc) {
                $expectedStatuses[(int) $doc['id']] = (string) ($doc['status'] ?? '');
            }

            $this->assertSame('online', $expectedStatuses[$targetDoctorId] ?? null);

            for ($i = 0; $i < 3; $i++) {
                $result = $this->get('/');
                $result->assertOK();
            }

            $actualStatuses = [];
            foreach ($doctorModel->orderBy('id', 'ASC')->findAll() as $doc) {
                $actualStatuses[(int) $doc['id']] = (string) ($doc['status'] ?? '');
            }

            $this->assertSame($expectedStatuses, $actualStatuses);
            $this->assertSame('online', $actualStatuses[$targetDoctorId] ?? null);
        } finally {
            if ($originalStatus !== null && $targetDoctorId !== null) {
                $doctorModel->update($targetDoctorId, ['status' => $originalStatus]);
            }
        }
    }
}
