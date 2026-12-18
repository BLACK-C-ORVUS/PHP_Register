<?php

$name = '';
$email = '';
$password = '';
$confirm = '';

$selected_gender = '';

$gender = [
    'male'   => 'آقا',
    'female' => 'خانم',
];

$interest_options = [
    'programming' => 'برنامه‌نویسی',
    'sports'      => 'ورزش',
    'music'       => 'موسیقی',
    'reading'     => 'کتاب‌خوانی',
];

$interests = [];

$agree = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $selected_gender = $_POST['gender'] ?? '';
    $interests = $_POST['interests'] ?? [];
    $agree = isset($_POST['agree']);
}

$errors = [];

if ($name === '') {
    $errors['name'] = 'نام و نام خانوادگی را وارد  کنید.';
} elseif (mb_strlen($name) < 3 || mb_strlen($name) > 50) {
    $errors['name'] = 'نام باید بین 3 تا 50 نویسه باشد.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'ایمیل واردشده معتبر نیست.';
}
if (strlen($password) < 8 ||
    !preg_match('/[A-Za-z]/', $password) ||
    !preg_match('/[0-9]/', $password)) {
    $errors['password'] = 'رمز عبور باید حداقل 8 نویسه و شامل حرف انگلیسی و عدد باشد.';
}
if ($confirm !== $password) {
    $errors['confirm'] = 'رمز عبور یکسان نیست .';
}
if (!array_key_exists($selected_gender, $gender)) {
    $errors['gender'] = 'جنسیت را انتخاب کنید.';
}
if (
    !is_array($interests) ||
    count($interests) < 1 ||
    count(array_diff($interests, array_keys($interest_options))) > 0
) {
    $errors['interests'] = 'حداقل یک علاقه ‌مندی را  انتخاب کنید.';
}
if (!is_array($interests) || count($interests) < 1) {
    $errors['interests'] = 'حداقل یک علاقه‌مندی را  انتخاب کنید.';
}
if (!$agree) {
    $errors['agree'] = 'تأیید قوانین الزامی است.';
}
if (count($errors) === 0) {
    $file = __DIR__ . '/data/new.json';
    $all = json_decode(file_get_contents($file), true);
    $all[] = [
        'name'       => $name,
        'email'      => $email,
        'password'   => password_hash($password, PASSWORD_DEFAULT),
        'gender'     => $selected_gender,
        'interests'  => $interests,
        'agree'      => $agree,
        'created_at' => date('Y-m-d H:i'),
    ];
    $json = json_encode($all, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    file_put_contents($file, $json);
    header('Location: register.php?saved=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<title>فرم ثبت نام </title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
  <a href="index.php">صفحه اصلی</a>
  <a href="add_news.php">ثبت نام دانشجو</a>
  <a href="register.php">ثبت نام  </a>
</nav>
<div class="container">
  <h1> ثبت نام </h1>
  <form method="post" novalidate
    <div class="field">
        <label for="name">نام و نام خانوادگی خودرا وارد کنید </label>
      <input type="text" id="name" name="name"  value="<?php echo  htmlspecialchars($name); ?>">
        <?php if (isset($errors['name'])): ?>
            <span class="error"><?php echo $errors['name']; ?></span>
        <?php endif; ?>
    </div>
  <div class="field">
      <label>جنسیت خود را انتخاب کنید:</label>
      <?php foreach ($gender as $key => $label): ?>
          <label>
              <input type="radio" name="gender" value="<?php echo $key; ?>"<?php if ($selected_gender === $key) echo 'checked'; ?>>
              <?php echo $label; ?>
          </label>
      <?php endforeach; ?>
      <?php if (isset($errors['gender'])): ?>
          <span class="error">
        <?php echo $errors['gender']; ?>
    </span>
      <?php endif; ?>
  </div>
    <div class="field">
      <label for="email"> ایمیل دانشجویی </label>
      <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" >
        <?php if (isset($errors['email'])): ?>
            <span class="error"><?php echo $errors['email']; ?></span>
        <?php endif; ?>
    </div>
      <div class="field">
          <label for="password">رمز عبور</label>
          <input type="password" id="password" name="password">
          <?php if (isset($errors['password'])): ?>
              <span class="error"><?php echo $errors['password']; ?></span>
          <?php endif; ?>
      </div>
      <div class="field">
          <label for="confirm">تکرار رمز عبور</label>
          <input type="password" id="confirm" name="confirm">
          <?php if (isset($errors['confirm'])): ?>
              <span class="error"><?php echo $errors['confirm']; ?></span>
          <?php endif; ?>
      </div>
      <div class="field">
          <label>علاقه‌مندی‌ها</label>
          <?php foreach ($interest_options as $key => $label): ?>
              <label>
                  <input type="checkbox" name="interests[]" value="<?php echo $key; ?>"<?php if (in_array($key, $interests)) echo 'checked'; ?>><?php echo $label; ?>
              </label>
          <?php endforeach; ?>
          <?php if (isset($errors['interests'])): ?>
              <span class="error"><?php echo $errors['interests']; ?></span>
          <?php endif; ?>
      </div>
    <div class="field">
      <label>
        <input type="checkbox" name="agree" value="1"  <?php if ($agree) { echo 'checked'; } ?>>قوانین رو میپذیرم
      </label>
        <?php if (isset($errors['agree'])): ?>
            <span class="error"><?php echo $errors['agree']; ?></span>
        <?php endif; ?>
    </div>

    <button type="submit">ثبت نام </button>
  </form>
</div>
</body>
</html>