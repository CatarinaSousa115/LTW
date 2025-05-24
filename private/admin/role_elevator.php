<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_login();

if (get_user_role() !== 'admin') {
    header("Location: /pages/unauthorized.html");
    exit();
}

$loggedInUserId = get_user_id();

$stmt = $pdo->prepare("SELECT id, name, email, role FROM User WHERE role != 'admin' AND id != ?");
$stmt->execute([$loggedInUserId]);
$users = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT id, name, email, role FROM User WHERE role = 'admin' AND id != ?");
$stmt->execute([$loggedInUserId]);
$admins = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['user_id'])) {
        $userId = $_POST['user_id'];

        $stmt = $pdo->prepare("SELECT * FROM User WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if ($user) {
            $stmt = $pdo->prepare("UPDATE User SET role = 'admin' WHERE id = ?");
            $stmt->execute([$userId]);
            $success = "User '{$user['name']}' has been elevated to Admin.";
        } else {
            $errors[] = "User not found.";
        }
    } elseif (isset($_POST['remove_admin_id'])) {
        $adminId = $_POST['remove_admin_id'];

        $stmt = $pdo->prepare("DELETE FROM User WHERE id = ?");
        $stmt->execute([$adminId]);

        $success = "Admin account has been deleted.";
    } elseif (isset($_POST['kick_out_id'])) {
        $userId = $_POST['kick_out_id'];
        error_log("Kick Out request received for user ID: $userId"); // Debugging log

        try {
            // Begin a transaction to ensure all deletions are atomic
            $pdo->beginTransaction();

            // Delete related data from other tables
            $stmt = $pdo->prepare("DELETE FROM TutoringSession WHERE user_id = :id");
            $stmt->execute([':id' => $userId]);

            $stmt = $pdo->prepare("DELETE FROM Review WHERE user_id = :id");
            $stmt->execute([':id' => $userId]);

            $stmt = $pdo->prepare("DELETE FROM Message WHERE sender_id = :id OR receiver_id = :id");
            $stmt->execute([':id' => $userId]);

            $stmt = $pdo->prepare("DELETE FROM Subscription WHERE user_id = :id");
            $stmt->execute([':id' => $userId]);

            $stmt = $pdo->prepare("DELETE FROM UserCategory WHERE user_id = :id");
            $stmt->execute([':id' => $userId]);

            $stmt = $pdo->prepare("DELETE FROM TutorApplication WHERE user_id = :id");
            $stmt->execute([':id' => $userId]);

            // Finally, delete the user
            $stmt = $pdo->prepare("DELETE FROM User WHERE id = :id");
            $stmt->execute([':id' => $userId]);

            // Commit the transaction
            $pdo->commit();

            error_log("User $userId and all related data have been successfully deleted."); // Debugging log
            $success = "User and all related data have been successfully deleted.";
        } catch (PDOException $e) {
            // Roll back the transaction in case of an error
            $pdo->rollBack();
            error_log("Failed to delete user $userId: " . $e->getMessage()); // Debugging log
            $errors[] = "Failed to delete user: " . $e->getMessage();
        }
    }

    // Refresh the user and admin lists
    $stmt = $pdo->prepare("SELECT id, name, email, role FROM User WHERE role != 'admin' AND id != ?");
    $stmt->execute([$loggedInUserId]);
    $users = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT id, name, email, role FROM User WHERE role = 'admin' AND id != ?");
    $stmt->execute([$loggedInUserId]);
    $admins = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Elevator</title>
    <link rel="stylesheet" href="/public/style/role_elevator.css">
    <link rel="stylesheet" href="../../public/style/header.css">
    <link rel="stylesheet" href="../../public/style/role_elevator.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
    <header id="header-placeholder"></header>

    <main class="role-elevator-box">
        <div class="header-row">
            <h2>Role Elevator</h2>
            <button id="admins-button" class="admins-button">Admins</button>
        </div>

        <input type="text" id="search-bar" placeholder="Search users by name..." />

        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <div class="table-container" id="users-table" style="<?= $stayOnAdmins ? 'display: none;' : 'display: block;' ?>">
            <?php if (empty($users)): ?>
                <p class="no-data-message">No users available to elevate.</p>
            <?php else: ?>
                <table id="user-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['id']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['role']) ?></td>
                                <td>
                                    <div class="button-row">
                                        <button class="elevate-button" data-id="<?= $user['id'] ?>" data-name="<?= htmlspecialchars($user['name']) ?>">Elevate</button>
                                        <button class="kick-out-button" data-id="<?= $user['id'] ?>" data-name="<?= htmlspecialchars($user['name']) ?>">Kick Out</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p id="no-users-message" style="display: none; margin-top: 1em;">No users match your search.</p>
            <?php endif; ?>
        </div>

        <div class="table-container" id="admins-table" style="<?= $stayOnAdmins ? 'display: block;' : 'display: none;' ?>">
            <?php if (empty($admins)): ?>
                <p class="no-data-message">No admins available to remove.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td><?= htmlspecialchars($admin['name']) ?></td>
                                <td><?= htmlspecialchars($admin['id']) ?></td>
                                <td><?= htmlspecialchars($admin['email']) ?></td>
                                <td><?= htmlspecialchars($admin['role']) ?></td>
                                <td>
                                    <button class="remove-admin-button" data-id="<?= $admin['id'] ?>" data-name="<?= htmlspecialchars($admin['name']) ?>">Remove</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

    <script type="module" src="/public/js/header.js"></script>

    <script>
        const searchBar = document.getElementById('search-bar');
        const tableRows = document.querySelectorAll('#user-table tbody tr');
        const noUsersMessage = document.getElementById('no-users-message');
        const userTableHead = document.querySelector('#user-table thead');

        searchBar.addEventListener('input', () => {
            const searchValue = searchBar.value.toLowerCase();
            let anyVisible = false;

            tableRows.forEach(row => {
                const nameCell = row.querySelector('td:first-child').textContent.toLowerCase();
                if (nameCell.includes(searchValue)) {
                    row.style.display = '';
                    anyVisible = true;
                } else {
                    row.style.display = 'none';
                }
            });

            if (!anyVisible) {
                noUsersMessage.style.display = 'block';
                userTableHead.style.display = 'none';
            } else {
                noUsersMessage.style.display = 'none';
                userTableHead.style.display = '';
            }
        });

        document.querySelectorAll('.elevate-button').forEach(button => {
            button.addEventListener('click', () => {
                const userId = button.getAttribute('data-id');
                const userName = button.getAttribute('data-name');
                if (confirm(`Are you sure you want to elevate ${userName} to Admin?`)) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '';
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'user_id';
                    input.value = userId;
                    form.appendChild(input);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });

        const adminsButton = document.getElementById('admins-button');
        const usersTable = document.getElementById('users-table');
        const adminsTable = document.getElementById('admins-table');

        if (adminsTable.style.display === 'block') {
            adminsButton.textContent = 'Users';
        } else {
            adminsButton.textContent = 'Admins';
        }

        adminsButton.addEventListener('click', () => {
            if (adminsTable.style.display === 'none') {
                adminsTable.style.display = 'block';
                usersTable.style.display = 'none';
                adminsButton.textContent = 'Users';
            } else {
                adminsTable.style.display = 'none';
                usersTable.style.display = 'block';
                adminsButton.textContent = 'Admins';
            }
        });

        document.querySelectorAll('.remove-admin-button').forEach(button => {
            button.addEventListener('click', () => {
                const adminId = button.getAttribute('data-id');
                const adminName = button.getAttribute('data-name');
                if (confirm(`Are you sure you want to remove ${adminName} from Admins? This will delete their account.`)) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '';
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'remove_admin_id';
                    input.value = adminId;
                    form.appendChild(input);

                    const stayOnAdminsInput = document.createElement('input');
                    stayOnAdminsInput.type = 'hidden';
                    stayOnAdminsInput.name = 'stay_on_admins';
                    stayOnAdminsInput.value = 'true';
                    form.appendChild(stayOnAdminsInput);

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });

        document.querySelectorAll('.kick-out-button').forEach(button => {
            button.addEventListener('click', () => {
                const userId = button.getAttribute('data-id');
                const userName = button.getAttribute('data-name');
                console.log(`Kick Out button clicked for user: ${userName} (ID: ${userId})`);
                if (confirm(`Are you sure you want to kick out ${userName}? This will delete their account and all related data.`)) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '';
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'kick_out_id';
                    input.value = userId;
                    form.appendChild(input);

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    </script>
</body>

</html>