
<?php
const STUDENTS_FILE = __DIR__ . '/data/new.json';
const GENDERS = [
    'male'   => 'آقا',
    'female' => 'خانم',
];
const INTERESTS = [
    'programming' => 'برنامه‌نویسی',
    'sports'      => 'ورزش',
    'music'       => 'موسیقی',
    'reading'     => 'کتاب‌خوانی',
];
function load_students(): array
{
    if (!is_file(STUDENTS_FILE)) {
        return [];
    }
    $data = json_decode(file_get_contents(STUDENTS_FILE), true);
    return is_array($data) ? $data : [];
}
function save_student(array $item): void
{
    $all = load_students();
    $item['id'] = count($all) + 1;
    $item['created_at'] = date('Y-m-d H:i');
    array_unshift($all, $item);
    if (!is_dir(dirname(STUDENTS_FILE))) {
        mkdir(dirname(STUDENTS_FILE), 0777, true);
    }
    $json = json_encode(
        $all,
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );
    file_put_contents(STUDENTS_FILE, $json, LOCK_EX);
}

