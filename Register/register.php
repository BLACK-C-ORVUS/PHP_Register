<?php
require_once __DIR__ . '/includes/init.php'; 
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
$selected = [];
$success = isset($_GET['saved']) && $_GET['saved'] === '1';
$agree = false;
$validator = new Validator();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = post_text('name');
    $email = post_text('email');
    $password = post_text('password', false);
    $confirm = post_text('confirm', false);
    $selected_gender = post_text('gender');
    $interests = post_list('interests');
    $agree = isset($_POST['agree']);


    $validator->required('name', $name,  'نام و نام خانوادگی را وارد کنید.');
    $validator->length('name', $name, 3, 50, 'نام باید بین 3 تا 50 نویسه باشد.  ');
    $validator->email('email', $email, 'ایمیل واردشده معتبر نیست  .');
    $validator->check('password', strlen($password) >= 8 && preg_match('/[A-Za-z]/', $password) === 1 && preg_match('/[0-9]/', $password) === 1,'رمز عبور باید حداقل 8 نویسه و شامل حرف انگلیسی و عدد باشد.'
    );
    $validator->check('confirm', $confirm === $password, 'تکرار رمز عبور با رمز عبور یکسان نیست.');

    $validator->inList('gender', $selected_gender, array_keys($gender), 'جنسیت را انتخاب کنید.');
    $validator->check('interests',count($interests) > 0 && count(array_diff($interests, array_keys($interest_options))) === 0,'حداقل یک علاقه‌مندی را انتخاب کنید.');
    $validator->check('agree', $agree, 'تأیید قوانین الزامی است.');

    if (!$validator->hasErrors()) {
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
}


 
$pageTitle = ' فرم ثبت نام '; 
require __DIR__ . '/includes/header.php'; 

?>


<h1> ثبت نام دانشجو</h1>

<?php if ($success): ?>
    <div class="success">اطلاعات با موفقیت ثبت شد.</div>
<?php endif; ?>

  <form method="post" novalidate>
    <div class="field">
        <label for="name">نام و نام خانوادگی خودرا وارد کنید </label>
    <input type="text" id="name" name="name"  value="<?php echo  e($name); ?>">
    <?php show_error($validator->error('name')); ?>
    </div>
    <div class="field">
        <label>جنسیت خود را انتخاب کنید: </label>
        <?php foreach ($gender as $key => $label): ?>
            <label>
                <input type="radio" name="gender" value="<?php echo $key; ?>"<?php if ($selected_gender === $key) echo 'checked'; ?>>
                <?php echo $label; ?>
            </label>
        <?php endforeach; ?>
        <?php show_error($validator->error('gender')); ?>
    </div>
    <div class="field">
      <label for="email"> ایمیل دانشجویی </label>
      <input type="email" id="email" name="email" value="<?php echo e($email); ?>" >
      <?php show_error($validator->error('email')); ?>
    </div>
      <div class="field">
          <label for="password">رمز عبور</label>
          <input type="password" id="password" name="password">
          <?php show_error($validator->error('password')); ?>
      </div>
      <div class="field">
          <label for="confirm">تکرار رمز عبور</label>
          <input type="password" id="confirm" name="confirm">
          <?php show_error($validator->error('confirm')); ?>
      </div>
      <div class="field">
        <label>علاقه‌مندی‌ها</label>
        <?php foreach ($interest_options as $key => $label): ?>
            <label>
                <input type="checkbox" name="interests[]" value="<?php echo $key; ?>"<?php if (in_array($key, $interests)) echo 'checked'; ?>><?php echo $label; ?>
            </label>
        <?php endforeach; ?>
        <?php show_error($validator->error('interests')); ?>
      </div>
    <div class="field">
      <label>
        <input type="checkbox" name="agree" value="1"  <?php if ($agree) { echo 'checked'; } ?>>قوانین رو میپذیرم
      </label>
        <?php show_error($validator->error('agree')); ?>
    </div>

    <button type="submit">ثبت نام </button>
  </form>
<?php require __DIR__ . '/includes/footer.php'; ?>