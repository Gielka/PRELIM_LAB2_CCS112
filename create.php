<?php
/**
 * create.php - CREATE: form display, server-side validation, prepared INSERT.
 */
session_start();
require __DIR__ . '/db.php';

$courses = [
    'BS Information Technology', 'BS Computer Science', 'BS Business Administration',
    'BS Education', 'BS Nursing', 'BS Engineering',
];
$yearLevels = [1, 2, 3, 4];
$statuses   = ['Enrolled', 'Inactive', 'Graduated'];

$errors = [];
$old = [
    'student_number' => '', 'first_name' => '', 'last_name' => '', 'email' => '',
    'birthdate' => '', 'course' => '', 'year_level' => '', 'address' => '', 'status' => 'Enrolled',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $_) {
        $old[$field] = trim($_POST[$field] ?? '');
    }

    // ---- Server-side validation ----
    if ($old['student_number'] === '') {
        $errors['student_number'] = 'Student number is required.';
    } elseif (!preg_match('/^\d{4}-\d{5}$/', $old['student_number'])) {
        $errors['student_number'] = 'Use the format YYYY-NNNNN, for example 2024-00123.';
    }

    foreach (['first_name' => 'First name', 'last_name' => 'Last name'] as $f => $label) {
        if ($old[$f] === '') {
            $errors[$f] = "$label is required.";
        } elseif (!preg_match("/^[\p{L}\p{M} .'\-]+$/u", $old[$f])) {
            $errors[$f] = "$label may only contain letters, spaces, periods, apostrophes and hyphens.";
        } elseif (mb_strlen($old[$f]) > 50) {
            $errors[$f] = "$label must be 50 characters or fewer.";
        }
    }

    if ($old['email'] === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 100) {
        $errors['email'] = 'Enter a valid email address, for example name@example.com.';
    }

    if ($old['birthdate'] === '') {
        $errors['birthdate'] = 'Birthdate is required.';
    } else {
        $d = DateTime::createFromFormat('Y-m-d', $old['birthdate']);
        if (!$d || $d->format('Y-m-d') !== $old['birthdate']) {
            $errors['birthdate'] = 'Enter a valid date.';
        } elseif ($d > new DateTime('today')) {
            $errors['birthdate'] = 'Birthdate cannot be in the future.';
        } elseif ($d->diff(new DateTime('today'))->y < 15) {
            $errors['birthdate'] = 'Student must be at least 15 years old.';
        }
    }

    if (!in_array($old['course'], $courses, true)) {
        $errors['course'] = 'Please choose a course from the list.';
    }

    if (!ctype_digit($old['year_level']) || !in_array((int) $old['year_level'], $yearLevels, true)) {
        $errors['year_level'] = 'Please choose a year level from 1 to 4.';
    }

    if (!in_array($old['status'], $statuses, true)) {
        $errors['status'] = 'Please choose a valid status.';
    }

    if ($old['address'] === '') {
        $errors['address'] = 'Address is required.';
    } elseif (mb_strlen($old['address']) > 255) {
        $errors['address'] = 'Address must be 255 characters or fewer.';
    }

    // ---- Insert only if everything is valid ----
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO students (student_number, first_name, last_name, email, birthdate, course, year_level, address, status)
                 VALUES (:sn, :fn, :ln, :email, :bd, :course, :yl, :address, :status)'
            );
            $stmt->execute([
                ':sn'      => $old['student_number'],
                ':fn'      => $old['first_name'],
                ':ln'      => $old['last_name'],
                ':email'   => strtolower($old['email']),
                ':bd'      => $old['birthdate'],
                ':course'  => $old['course'],
                ':yl'      => (int) $old['year_level'],
                ':address' => $old['address'],
                ':status'  => $old['status'],
            ]);

            $_SESSION['flash'] = [
                'type'    => 'success',
                'message' => $old['first_name'] . ' ' . $old['last_name'] . ' was added to the student records.',
            ];
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') { // UNIQUE violation
                if (stripos($ex->getMessage(), 'uq_students_email') !== false) {
                    $errors['email'] = 'This email address is already registered.';
                } else {
                    $errors['student_number'] = 'This student number is already registered.';
                }
            } else {
                error_log('Insert failed: ' . $ex->getMessage());
                $errors['general'] = 'The record could not be saved because of a database error. Please try again.';
            }
        }
    }
}

$pageTitle  = 'Add a student';
$activePage = 'add';
require __DIR__ . '/includes/header.php';

function fieldClass(array $errors, string $name): string
{
    return isset($errors[$name]) ? 'is-invalid' : '';
}
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <h1 class="page-title">Add a student</h1>
    <p class="text-muted mb-4">Fields marked <span class="text-danger">*</span> are required.</p>

    <?php if ($errors): ?>
      <div class="alert alert-danger" role="alert">
        <strong>The record was not saved.</strong>
        <?= isset($errors['general']) ? e($errors['general']) : 'Fix the highlighted fields and try again.' ?>
      </div>
    <?php endif; ?>

    <form method="post" action="create.php" novalidate class="form-panel">
      <div class="row g-3">
        <div class="col-md-5">
          <label for="student_number" class="form-label">Student number <span class="text-danger">*</span></label>
          <input type="text" id="student_number" name="student_number" maxlength="10" placeholder="2024-00123"
                 class="form-control <?= fieldClass($errors, 'student_number') ?>" value="<?= e($old['student_number']) ?>">
          <div class="invalid-feedback"><?= e($errors['student_number'] ?? '') ?></div>
        </div>

        <div class="col-md-7">
          <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
          <input type="email" id="email" name="email" maxlength="100"
                 class="form-control <?= fieldClass($errors, 'email') ?>" value="<?= e($old['email']) ?>">
          <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
        </div>

        <div class="col-md-6">
          <label for="first_name" class="form-label">First name <span class="text-danger">*</span></label>
          <input type="text" id="first_name" name="first_name" maxlength="50"
                 class="form-control <?= fieldClass($errors, 'first_name') ?>" value="<?= e($old['first_name']) ?>">
          <div class="invalid-feedback"><?= e($errors['first_name'] ?? '') ?></div>
        </div>

        <div class="col-md-6">
          <label for="last_name" class="form-label">Last name <span class="text-danger">*</span></label>
          <input type="text" id="last_name" name="last_name" maxlength="50"
                 class="form-control <?= fieldClass($errors, 'last_name') ?>" value="<?= e($old['last_name']) ?>">
          <div class="invalid-feedback"><?= e($errors['last_name'] ?? '') ?></div>
        </div>

        <div class="col-md-4">
          <label for="birthdate" class="form-label">Birthdate <span class="text-danger">*</span></label>
          <input type="date" id="birthdate" name="birthdate" max="<?= date('Y-m-d') ?>"
                 class="form-control <?= fieldClass($errors, 'birthdate') ?>" value="<?= e($old['birthdate']) ?>">
          <div class="invalid-feedback"><?= e($errors['birthdate'] ?? '') ?></div>
        </div>

        <div class="col-md-5 col-8">
          <label for="course" class="form-label">Course <span class="text-danger">*</span></label>
          <select id="course" name="course" class="form-select <?= fieldClass($errors, 'course') ?>">
            <option value="">Choose a course</option>
            <?php foreach ($courses as $c): ?>
              <option value="<?= e($c) ?>" <?= $old['course'] === $c ? 'selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback"><?= e($errors['course'] ?? '') ?></div>
        </div>

        <div class="col-md-3 col-4">
          <label for="year_level" class="form-label">Year <span class="text-danger">*</span></label>
          <select id="year_level" name="year_level" class="form-select <?= fieldClass($errors, 'year_level') ?>">
            <option value="">Year</option>
            <?php foreach ($yearLevels as $y): ?>
              <option value="<?= $y ?>" <?= $old['year_level'] === (string) $y ? 'selected' : '' ?>><?= $y ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback"><?= e($errors['year_level'] ?? '') ?></div>
        </div>

        <div class="col-12">
          <span class="form-label d-block">Status <span class="text-danger">*</span></span>
          <?php foreach ($statuses as $i => $st): ?>
            <div class="form-check form-check-inline">
              <input class="form-check-input <?= fieldClass($errors, 'status') ?>" type="radio" name="status"
                     id="status<?= $i ?>" value="<?= e($st) ?>" <?= $old['status'] === $st ? 'checked' : '' ?>>
              <label class="form-check-label" for="status<?= $i ?>"><?= e($st) ?></label>
            </div>
          <?php endforeach; ?>
          <?php if (isset($errors['status'])): ?><div class="text-danger small mt-1"><?= e($errors['status']) ?></div><?php endif; ?>
        </div>

        <div class="col-12">
          <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
          <textarea id="address" name="address" rows="2" maxlength="255"
                    class="form-control <?= fieldClass($errors, 'address') ?>"><?= e($old['address']) ?></textarea>
          <div class="invalid-feedback"><?= e($errors['address'] ?? '') ?></div>
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-brand">Save student</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>