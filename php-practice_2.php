<?php
// Q1 tic-tac問題
echo '1から100までのカウントを開始します' . "\n";

for($i= 1; $i <= 100; $i++){
    if($i % 4 === 0 && $i % 5 === 0){
        echo 'tic-tac' . "\n";
    }elseif ($i % 4 === 0){
        echo 'tic' . "\n";
    }elseif ($i % 5 === 0) {
        echo 'tac' . "\n";
    }else {
        echo $i . "\n";
    }
}

// Q2 多次元連想配列
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

//問題１
echo $personalInfos[1]['name'] . 'の電話番号は' . $personalInfos[1]['tel'] . 'です。';

//問題2
foreach ($personalInfos as $num => $array){
    echo $num + 1 . '番目の' .  $array['name'] . 'のメールアドレスは' . $array['mail'] . 'で、電話番号は' . $array['tel'] . 'です。' . "\n"; 
}

//問題3
$ageList = [25, 30, 18];

foreach ($personalInfos as $array => $age){
    $personalInfos[$array] ['age'] = $ageList[$array];
}

var_dump($personalInfos);

// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }
    
    public function introduce()
    {
        echo '学籍番号' . $this->studentId  . '番の生徒は' . $this->studentName . 'です。';
    }
}

$yamada = new Student('120', '山田');

$yamada->introduce();

// Q4 オブジェクト-2
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($class)
    {
        echo $this->studentName . 'は' . $class .  'の授業に出席しました。学籍番号:' . $this->studentId;
    }
}

$yamada = new Student('120', '山田');
$yamada->attend('PHP');

// Q5 定義済みクラス
//問題1
$date = new DateTime();
echo $date->modify('-1 months')->format('Y-m-d');

//問題2
$date1 = new DateTime('now');
$date2 = new DateTime('1992-04-25');
$interval = $date2->diff($date1);
echo 'あの日から' . $interval->format('%a') . '日経過しました。';

?>