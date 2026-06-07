<?php
class UserController
{

    public function index()
    {
        Auth::requireRole('admin');

        $page = $_GET['p'] ?? 1;
        $role = $_GET['role'] ?? '';
        $perPage = 10;

        $userModel = new UserModel();
        $totalUsers = $userModel->countAll($role);
        $users = $userModel->getAllPaginated($page, $perPage, $role);

        $paginator = new Paginator($totalUsers, $perPage, $page);

        require_once __DIR__ . '/../views/users/index.php';
    }

    public function create()
    {
        Auth::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
                header('Location: index.php?page=users');
                exit;
            }

            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'patient';
            $phone = $_POST['phone'] ?? '';

            $errors = [];
            if (empty($name)) $errors[] = "Name is required";
            if (empty($email)) $errors[] = "Email is required";
            if (empty($password)) $errors[] = "Password is required";
            if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";

            if (empty($errors)) {
                $userModel = new UserModel();
                $existing = $userModel->findByEmail($email);

                if ($existing) {
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Email already exists'];
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                    $userId = $userModel->create([
                        'name' => $name,
                        'email' => $email,
                        'password' => $hashedPassword,
                        'role' => $role,
                        'phone' => $phone
                    ]);

                    if ($role == 'doctor' && $userId) {
                        $doctorModel = new DoctorModel();
                        $doctorModel->create([
                            'user_id' => $userId,
                            'specialization_id' => $_POST['specialization_id'] ?? 1,
                            'bio' => $_POST['bio'] ?? '',
                            'consultation_fee' => $_POST['consultation_fee'] ?? 0,
                            'available_days' => 'Sun,Mon,Tue,Wed,Thu'
                        ]);
                    }

                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'User created successfully'];
                    header('Location: index.php?page=users');
                    exit;
                }
            } else {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => implode(', ', $errors)];
            }
        }

        $specializationModel = new SpecializationModel();
        $specializations = $specializationModel->getAll();

        require_once __DIR__ . '/../views/users/create.php';
    }

    public function edit()
    {
        Auth::requireRole('admin');

        $id = $_GET['id'] ?? 0;
        $userModel = new UserModel();
        $user = $userModel->findById($id);

        if (!$user) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'User not found'];
            header('Location: index.php?page=users');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
                header('Location: index.php?page=users&action=edit&id=' . $id);
                exit;
            }

            $name = trim($_POST['name'] ?? '');
            $phone = $_POST['phone'] ?? '';

            $userModel->update($id, ['name' => $name, 'phone' => $phone]);

            if (!empty($_POST['new_password'])) {
                if (strlen($_POST['new_password']) >= 6) {
                    $userModel->updatePassword($id, password_hash($_POST['new_password'], PASSWORD_BCRYPT));
                }
            }

            $_SESSION['flash'] = ['type' => 'success', 'message' => 'User updated successfully'];
            header('Location: index.php?page=users');
            exit;
        }

        require_once __DIR__ . '/../views/users/edit.php';
    }

    public function toggle()
    {
        Auth::requireRole('admin');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
            header('Location: index.php?page=users');
            exit;
        }

        $id = $_POST['id'] ?? 0;

        if ($id == Auth::userId()) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'You cannot deactivate your own account'];
            header('Location: index.php?page=users');
            exit;
        }

        $userModel = new UserModel();
        $userModel->toggleActive($id);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'User status updated'];
        header('Location: index.php?page=users');
        exit;
    }
    public function editProfile()
    {
        $userId = Auth::userId();
        $role = Auth::role();

        $userModel = new UserModel();
        $user = $userModel->findById($userId);

        if (!$user) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'User not found'];
            header('Location: index.php?page=dashboard');
            exit;
        }

        $doctorData = null;
        if ($role == 'doctor') {
            $doctorModel = new DoctorModel();
            $doctorData = $doctorModel->findByUserId($userId);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid security token'];
                header('Location: index.php?page=users&action=editProfile');
                exit;
            }

            $name = trim($_POST['name'] ?? '');
            $phone = $_POST['phone'] ?? '';

            $userModel->update($userId, ['name' => $name, 'phone' => $phone]);

            if (!empty($_POST['new_password'])) {
                if (strlen($_POST['new_password']) >= 6) {
                    $userModel->updatePassword($userId, password_hash($_POST['new_password'], PASSWORD_BCRYPT));
                    $_SESSION['flash_message'] = 'Password updated successfully';
                } else {
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Password must be at least 6 characters'];
                    header('Location: index.php?page=users&action=editProfile');
                    exit;
                }
            }

            if ($role == 'doctor' && $doctorData) {
                $doctorModel = new DoctorModel();
                $doctorModel->update($doctorData['id'], [
                    'specialization_id' => $doctorData['specialization_id'],
                    'bio' => $_POST['bio'] ?? '',
                    'consultation_fee' => $doctorData['consultation_fee'],
                    'available_days' => $doctorData['available_days']
                ]);
            }

            $_SESSION['user']['name'] = $name;

            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Profile updated successfully'];
            header('Location: index.php?page=dashboard');
            exit;
        }

        require_once __DIR__ . '/../views/users/edit_profile.php';
    }
}
