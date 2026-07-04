<?php

class StudentController
{
    private function currentStudent(): array
    {
        $studentModel = new Student();
        $student = $studentModel->findByUserId(Auth::id());
        if (!$student) {
            Flash::set('error', 'Student profile not found.');
            global $BASE_URL;
            header('Location: ' . $BASE_URL . '/login');
            exit;
        }
        return $student;
    }

    public function dashboard(): void
    {
        Auth::require('student');
        $student = $this->currentStudent();

        $requestModel = new ClearanceRequest();
        $requests = $requestModel->findByStudentId((int)$student['student_id']);

        require __DIR__ . '/../views/student/dashboard.php';
    }

    public function showNewRequest(): void
    {
        Auth::require('student');
        $student = $this->currentStudent();
        $csrf = Auth::csrfToken();
        require __DIR__ . '/../views/student/new_request.php';
    }

    public function createRequest(): void
    {
        global $BASE_URL, $APP;
        Auth::require('student');

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Invalid session token, please try again.');
            header('Location: ' . $BASE_URL . '/student/requests/new');
            exit;
        }

        $student = $this->currentStudent();

        $v = new Validator($_POST);
        $v->required('session', 'Session');
        if ($v->fails()) {
            Flash::set('error', $v->firstError());
            header('Location: ' . $BASE_URL . '/student/requests/new');
            exit;
        }
        $session = $v->clean('session');

        $requestModel = new ClearanceRequest();
        $unitModel = new ClearanceUnit();

        $db = Database::connect();
        $db->beginTransaction();
        try {
            $clearanceId = $requestModel->generateClearanceId();
            $requestId = $requestModel->create((int)$student['student_id'], $clearanceId, $session);
            $unitModel->createMany($requestId, $APP['clearance_units']);
            $db->commit();
        } catch (Exception $e) {
            $db->rollBack();
            Flash::set('error', 'Could not submit clearance request. Please try again.');
            header('Location: ' . $BASE_URL . '/student/requests/new');
            exit;
        }

        ActivityLog::record(Auth::id(), "Submitted clearance request $clearanceId");
        Flash::set('success', "Clearance request submitted. Your Clearance ID is $clearanceId.");
        header('Location: ' . $BASE_URL . '/student/requests/' . $requestId);
        exit;
    }

    public function showRequest(string $requestId): void
    {
        global $BASE_URL;
        Auth::require('student');
        $student = $this->currentStudent();

        $requestModel = new ClearanceRequest();
        $request = $requestModel->findById((int)$requestId);

        if (!$request || (int)$request['student_id'] !== (int)$student['student_id']) {
            Flash::set('error', 'Request not found.');
            header('Location: ' . $BASE_URL . '/student/dashboard');
            exit;
        }

        $unitModel = new ClearanceUnit();
        $units = $unitModel->findByRequestId((int)$request['request_id']);

        require __DIR__ . '/../views/student/request_status.php';
    }

    public function deleteRequest(string $requestId): void
    {
        global $BASE_URL;
        Auth::require('student');

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Invalid session token, please try again.');
            header('Location: ' . $BASE_URL . '/student/dashboard');
            exit;
        }

        $student = $this->currentStudent();

        $requestModel = new ClearanceRequest();
        $request = $requestModel->findById((int)$requestId);

        if (!$request || (int)$request['student_id'] !== (int)$student['student_id']) {
            Flash::set('error', 'Request not found.');
            header('Location: ' . $BASE_URL . '/student/dashboard');
            exit;
        }

        if ($request['status'] !== 'Pending') {
            Flash::set('error', 'Only pending requests can be withdrawn.');
            header('Location: ' . $BASE_URL . '/student/dashboard');
            exit;
        }

        $requestModel->delete((int)$requestId);
        ActivityLog::record(Auth::id(), "Withdrew clearance request #{$requestId}");
        Flash::set('success', 'Clearance request withdrawn.');
        header('Location: ' . $BASE_URL . '/student/dashboard');
        exit;
    }

    public function showSearch(): void
    {
        Auth::require('student');
        require __DIR__ . '/../views/student/search.php';
    }

    public function search(): void
    {
        global $BASE_URL;
        Auth::require('student');
        $term = trim($_GET['clearance_id'] ?? '');

        if ($term === '') {
            Flash::set('error', 'Enter a Clearance ID to search.');
            header('Location: ' . $BASE_URL . '/student/search');
            exit;
        }

        $requestModel = new ClearanceRequest();
        $result = $requestModel->findByClearanceId($term);

        if (!$result) {
            Flash::set('error', 'No clearance request found for that Clearance ID.');
            header('Location: ' . $BASE_URL . '/student/search');
            exit;
        }

        header('Location: ' . $BASE_URL . '/student/requests/' . $result['request_id']);
        exit;
    }

    public function showProfile(): void
    {
        Auth::require('student');
        $student = $this->currentStudent();
        $csrf = Auth::csrfToken();
        require __DIR__ . '/../views/student/profile.php';
    }

    public function updateProfile(): void
    {
        global $BASE_URL;
        Auth::require('student');

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Invalid session token, please try again.');
            header('Location: ' . $BASE_URL . '/student/profile');
            exit;
        }

        $student = $this->currentStudent();
        $v = new Validator($_POST);
        $department = $v->clean('department');
        $level = $v->clean('level');

        $studentModel = new Student();
        $studentModel->update((int)$student['student_id'], $department, $level);

        ActivityLog::record(Auth::id(), 'Updated profile');
        Flash::set('success', 'Profile updated.');
        header('Location: ' . $BASE_URL . '/student/profile');
        exit;
    }
}
