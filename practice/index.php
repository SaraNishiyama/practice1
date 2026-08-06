<?php
$base = '..';
$site_name = 'コーディング教材';
$title = 'サンプル';
$description = 'NRでのコーディング練習用の教材のサンプルページです。';
$favicon = 'favicon.ico';
$local_path = '/sample/'; // サイトのルートからのパスを記入
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= "$title | $site_name" ?></title>
<meta name="description" content="<?= $description ?>">
<link rel="icon" href="<?= $base . '/' . $favicon ?>">  
<link rel="stylesheet" href="<?="style.css"?>">
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <h1>PHOTO BOOK 2</h1>
    </header>
    <main>
        <img src="mainvisual.jpg" alt="mainvisual">
        <div class="inner">
            <section class="index">
                <h2>INDEX</h2>
                    <ol>
                        <li>タイトルタイトルタイトルタイトルタイトルタイトルタイトル</li>
                        <li>タイトルタイトルタイトルタイトルタイトルタイトルタイトル</li>
                        <li>タイトルタイトルタイトルタイトルタイトルタイトルタイトル</li>
                        <li>タイトルタイトルタイトルタイトルタイトルタイトルタイトル</li>
                        <li>タイトルタイトルタイトルタイトルタイトルタイトルタイトル</li>
                    </ol>
            </section>
            <ul>
                <li><img src="photo1.jpg" alt="photo1"></li>
                <li><img src="photo2.jpg" alt="photo2"></li>
                <li><img src="photo3.jpg" alt="photo3"></li>
                <li><img src="photo4.jpg" alt="photo4"></li>
            </ul>
            <section class="detail">
                <h2>DETAIL</h2>
                <div class="describe">
                    <div class="ex">
                        <dl>
                            <dt>著者：</dt>
                            <dd>タイトルタイトルタイトル</dd>
                        </dl>
                        <dl>
                            <dt>出版社：</dt>
                            <dd>タイトルタイトルタイトル</dd>
                        </dl>
                        <dl>
                            <dt>発行年：</dt>
                            <dd>2021年1月1日</dd>
                        </dl>
                    </div>
                    <div class="content">
                        <p>テキストテキストテキストテキストテキストテキストテキストテキストテキスト</p>
                        <p>テキストテキストテキストテキストテキストテキストテキストテキストテキスト</p>
                        <a class="link" href="#">オンラインストアで見る</a>
                    </div>
                </div>
            </section>  
        </div>    
    </main>
    <footer>
        <p>©2021 PHOTO BOOK 2</p>
    </footer>
</body>
</html>
