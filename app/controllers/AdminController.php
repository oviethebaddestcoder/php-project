<?php

class AdminController
{
    private function currentAdmin(): array
    {
        $adminModel = new AdminUser();
        $admin = $adminModel->findByUserId(Auth::id());
        if (!$admin) {
            Flash::set('error', 'Admin profile not found.');
            global $BASE_URL;
            header('Location: ' . $BASE_URL . '/login');
            exit;
        }
        return $admin;
    }

    public function dashboard(): void
    {
        Auth::require('admin');
        $requestModel = new ClearanceRequest();
        $requests = $requestModel->all();

        $total = count($requests);
        $pending = count(array_filter($requests, fn($r) => $r['status'] === 'Pending'));
        $approved = count(array_filter($requests, fn($r) => $r['status'] === 'Approved'));
        $rejected = count(array_filter($requests, fn($r) => $r['status'] === 'Rejected'));

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function showRequest(string $requestId): void
    {
        Auth::require('admin');
        $requestModel = new ClearanceRequest();
        $request = $requestModel->findById((int)$requestId);

        if (!$request) {
            Flash::set('error', 'Request not found.');
            global $BASE_URL;
            header('Location: ' . $BASE_URL . '/admin/dashboard');
            exit;
        }

        $unitModel = new ClearanceUnit();
        $units = $unitModel->findByRequestId((int)$request['request_id']);

        $approvalModel = new Approval();
        $approvals = $approvalModel->findByRequestId((int)$request['request_id']);

        $csrf = Auth::csrfToken();
        require __DIR__ . '/../views/admin/request_detail.php';
    }

    public function updateUnit(string $unitId): void
    {
        global $BASE_URL;
        Auth::require('admin');

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Invalid session token, please try again.');
            header('Location: ' . $BASE_URL . '/admin/dashboard');
            exit;
        }

        $unitModel = new ClearanceUnit();
        $unit = $unitModel->findById((int)$unitId);

        if (!$unit) {
            Flash::set('error', 'Clearance unit not found.');
            header('Location: ' . $BASE_URL . '/admin/dashboard');
            exit;
        }

        $v = new Validator($_POST);
        $v->required('unit_status', 'Status')->in('unit_status', ['Pending', 'Approved', 'Rejected'], 'Status');
        if ($v->fails()) {
            Flash::set('error', $v->firstError());
            header('Location: ' . $BASE_URL . '/admin/requests/' . $unit['request_id']);
            exit;
        }

        $status = $v->clean('unit_status');
        $remark = $v->clean('remark');

        $unitModel->updateStatus((int)$unitId, $status, $remark ?: null);

        $requestModel = new ClearanceRequest();
        $overall = $requestModel->recomputeStatus((int)$unit['request_id']);

        $admin = $this->currentAdmin();
        $approvalModel = new Approval();
        $approvalModel->create((int)$unit['request_id'], (int)$admin['admin_id'], $status,
            "{$unit['unit_name']}: $remark");

        ActivityLog::record(Auth::id(),
            "Set {$unit['unit_name']} to $status for request #{$unit['request_id']} (overall: $overall)");

        Flash::set('success', "{$unit['unit_name']} marked as $status.");
        header('Location: ' . $BASE_URL . '/admin/requests/' . $unit['request_id']);
        exit;
    }

    public function updateRequestStatus(string $requestId): void
    {
        global $BASE_URL;
        Auth::require('admin');

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Invalid session token, please try again.');
            header('Location: ' . $BASE_URL . '/admin/requests/' . $requestId);
            exit;
        }

        $v = new Validator($_POST);
        $v->required('status', 'Status')->in('status', ['Pending', 'Approved', 'Rejected'], 'Status');
        if ($v->fails()) {
            Flash::set('error', $v->firstError());
            header('Location: ' . $BASE_URL . '/admin/requests/' . $requestId);
            exit;
        }

        $status = $v->clean('status');
        $requestModel = new ClearanceRequest();
        $requestModel->updateStatus((int)$requestId, $status);

        $admin = $this->currentAdmin();
        $approvalModel = new Approval();
        $approvalModel->create((int)$requestId, (int)$admin['admin_id'], $status, 'Overall status override');

        ActivityLog::record(Auth::id(), "Overrode overall status of request #{$requestId} to $status");
        Flash::set('success', 'Request status updated.');
        header('Location: ' . $BASE_URL . '/admin/requests/' . $requestId);
        exit;
    }

    public function deleteRequest(string $requestId): void
    {
        global $BASE_URL;
        Auth::require('admin');

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Invalid session token, please try again.');
            header('Location: ' . $BASE_URL . '/admin/dashboard');
            exit;
        }

        $requestModel = new ClearanceRequest();
        $request = $requestModel->findById((int)$requestId);
        if (!$request) {
            Flash::set('error', 'Request not found.');
            header('Location: ' . $BASE_URL . '/admin/dashboard');
            exit;
        }

        $requestModel->delete((int)$requestId);
        ActivityLog::record(Auth::id(), "Deleted clearance request #{$requestId} ({$request['clearance_id']})");
        Flash::set('success', 'Clearance request deleted.');
        header('Location: ' . $BASE_URL . '/admin/dashboard');
        exit;
    }

    public function addUnit(string $requestId): void
    {
        global $BASE_URL;
        Auth::require('admin');

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Invalid session token, please try again.');
            header('Location: ' . $BASE_URL . '/admin/requests/' . $requestId);
            exit;
        }

        $v = new Validator($_POST);
        $v->required('unit_name', 'Unit name');
        if ($v->fails()) {
            Flash::set('error', $v->firstError());
            header('Location: ' . $BASE_URL . '/admin/requests/' . $requestId);
            exit;
        }

        $unitModel = new ClearanceUnit();
        $unitModel->create((int)$requestId, $v->clean('unit_name'));

        $requestModel = new ClearanceRequest();
        $requestModel->recomputeStatus((int)$requestId);

        ActivityLog::record(Auth::id(), "Added clearance unit to request #{$requestId}");
        Flash::set('success', 'Clearance unit added.');
        header('Location: ' . $BASE_URL . '/admin/requests/' . $requestId);
        exit;
    }

    public function deleteUnit(string $unitId): void
    {
        global $BASE_URL;
        Auth::require('admin');

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Invalid session token, please try again.');
            header('Location: ' . $BASE_URL . '/admin/dashboard');
            exit;
        }

        $unitModel = new ClearanceUnit();
        $unit = $unitModel->findById((int)$unitId);
        if (!$unit) {
            Flash::set('error', 'Unit not found.');
            header('Location: ' . $BASE_URL . '/admin/dashboard');
            exit;
        }

        $requestId = (int)$unit['request_id'];
        $unitModel->delete((int)$unitId);

        $requestModel = new ClearanceRequest();
        $requestModel->recomputeStatus($requestId);

        ActivityLog::record(Auth::id(), "Removed clearance unit '{$unit['unit_name']}' from request #{$requestId}");
        Flash::set('success', 'Clearance unit removed.');
        header('Location: ' . $BASE_URL . '/admin/requests/' . $requestId);
        exit;
    }

    public function showSearch(): void
    {
        Auth::require('admin');
        $results = [];
        $term = trim($_GET['q'] ?? '');
        if ($term !== '') {
            $requestModel = new ClearanceRequest();
            $results = $requestModel->search($term);
        }
        require __DIR__ . '/../views/admin/search.php';
    }

    public function logs(): void
    {
        Auth::require('admin');
        $logModel = new ActivityLog();
        $logs = $logModel->recent(100);
        require __DIR__ . '/../views/admin/logs.php';
    }
}
