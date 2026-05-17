<?php
// Q1 変数と文字列
$name = '長谷川';
echo "私の名前は「{$name}」です。";

// Q2 四則演算
$num = 5 * 4;
echo $num;
echo $num / 2;

// Q3 日付操作
date_default_timezone_set('Asia/Tokyo');
echo "現在時刻は、" . date("Y年m月d日 H時i分s秒") . " です。 ";

// Q4 条件分岐-1 if文
$device = 'mac';

if ($device === 'windows') {
    echo '使用OSは、windowsです。';
} else {
    if ($device === 'mac') {
        echo '使用OSは、macです。';
    } else {
        echo 'どちらでもありません。';
    }
}

// Q5 条件分岐-2 三項演算子
$age = 20;
$message = ($age > 18) ? '成人です。' : '未成年です。';
echo $message;

// Q6 配列
$array = ['東京都', '埼玉県', '神奈川県', '千葉県', '栃木県', '茨城県', '群馬県'];
echo $array[4] . 'と' . $array[3] . 'は関東地方の都道府県です。';

// Q7 連想配列-1
$prefectures = [
    '東京都' => '新宿区', 
    '神奈川県' => '横浜市', 
    '千葉県' => '千葉市', 
    '埼玉県' => 'さいたま市', 
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市', 
    '茨城県' => '水戸市' 
];

foreach ($prefectures as $prefectures) {
    echo $prefectures . "\n";
}

// Q8 連想配列-2
$prefectures = [
    '東京都' => '新宿区', 
    '神奈川県' => '横浜市', 
    '千葉県' => '千葉市', 
    '埼玉県' => 'さいたま市', 
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市', 
    '茨城県' => '水戸市' 
];

foreach ($prefectures as $key => $value) {
    if ($key === '埼玉県') {
        echo $key . 'の県庁所在地は' . $value . 'です。';
    }
}

// Q9 連想配列-3
$prefectures = [
    '東京都' => '新宿区', 
    '神奈川県' => '横浜市', 
    '千葉県' => '千葉市', 
    '埼玉県' => 'さいたま市', 
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市', 
    '茨城県' => '水戸市', 
    '愛知県' => '名古屋市',
    '大阪府' => '大阪市',
];

foreach ($prefectures as $key => $value) {
    if ($key === '東京都' ||
        $key === '神奈川県' ||
        $key === '千葉県' ||
        $key === '埼玉県' ||
        $key === '栃木県' ||
        $key === '群馬県' ||
        $key === '茨城県'
    ) {
        echo $key . 'の県庁所在地は' . $value . 'です。' . "\n";
    } else {
        echo $key . 'は関東地方ではありません。' . "\n";
    }
}

// Q10 関数-1
function hello($name)
{
    echo $name . 'さんこんにちは。';
}

hello('長谷川');
hello('畑');

// Q11 関数-2
function calcTaxInPrice($price)
{
    $taxInPrice = $price * 1.1;
    return $price . '円の商品の税込価格は' . $taxInPrice . '円です。';
}

$price = 1000;
echo calcTaxInPrice($price);

// Q12 関数とif文
function distinguishNum($num)
{
    if ($num % 2 === 0){
        echo $num . 'は偶数です。';
    } else {
        echo $num . 'は奇数です。';
    }
}

distinguishNum(25);
distinguishNum(84);

// Q13 関数とswitch文
function evaluateGrade($result){
    switch ($result) {
        case 'A':
        case 'B':
            return '合格です。';

        case 'C':
            return '合格ですが追加課題があります。';

        case 'D':
            return '不合格です。';

        default:
            return '判定不明です。講師に問い合わせてください。';
    }
}

echo evaluateGrade('C');
echo evaluateGrade('F');

?>