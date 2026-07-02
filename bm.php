<?php
// 读取导出的 txt 文件内容
$fileContent = file_get_contents('FB-100076170231818.txt');

// 读取暂停清洗的店铺名单：suspend.json 每一行一个店铺名
$suspendFile = 'suspend.json';
$suspendNames = [];

if (file_exists($suspendFile)) {
    $suspendLines = file($suspendFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($suspendLines as $line) {
        $name = trim($line);

        if ($name !== '') {
            $suspendNames[$name] = true;
        }
    }
}

// 捕获包含 access_token 的完整平级 JSON 对象块
preg_match_all('/{[^{}]*"access_token"\s*:\s*"[^"]+"[^{}]*}/i', $fileContent, $matches);

$uniquePages = [];

if (!empty($matches[0])) {
    foreach ($matches[0] as $jsonBlock) {
        $pageData = json_decode($jsonBlock, true);

        if (json_last_error() === JSON_ERROR_NONE && !empty($pageData['id'])) {
            $pageName = $pageData['name'] ?? '未命名主页';

            // 如果店铺名出现在 suspend.json 中，则跳过，不写入 fb_auto_poster.php 的 $pageMatrix
            if (isset($suspendNames[$pageName])) {
                continue;
            }

            $pageId = $pageData['id'];

            if (!isset($uniquePages[$pageId])) {
                $uniquePages[$pageId] = [
                    'name'         => $pageName,
                    'id'           => $pageId,
                    'access_token' => $pageData['access_token'],
                    'phone'        => $pageData['phone'] ?? ''
                ];
            }
        }
    }
}

$totalUniquePages = count($uniquePages);

echo "去重后真实主页总数: " . $totalUniquePages . " 项\n";
echo "--------------------------------------------------\n";

// 自定义 PHP 数组格式输出逻辑
$outputString = "";
$pagesCount = count($uniquePages);
$i = 0;

foreach ($uniquePages as $page) {
    // 过滤可能存在的特殊字符转义问题
    $name = str_replace('"', '\"', $page['name']);
    $token = $page['access_token'];
    $phone = $page['phone'];
    
    $outputString .= "    [\n";
    $outputString .= "        \"name\" => \"{$name}\",\n";
    $outputString .= "        \"id\" => \"{$page['id']}\",\n";
    $outputString .= "        \"access_token\" => \"{$token}\",\n";
    $outputString .= "        \"phone\" => \"{$phone}\"\n";
    $outputString .= "    ]";
    
    $i++;
    // 处理末尾逗号
    if ($i < $pagesCount) {
        $outputString .= ",\n";
    } else {
        $outputString .= "\n";
    }
}

// 直接替换 fb_auto_poster.php 文件里的 $pageMatrix 数据，不再生成 clean_pages.json
$targetFile = 'fb_auto_poster.php';

if (!file_exists($targetFile)) {
    exit("错误：未找到 {$targetFile}\n");
}

$posterContent = file_get_contents($targetFile);
$newPageMatrix = "\$pageMatrix = [\n" . $outputString . "\n];\n\n";

$newPosterContent = preg_replace(
    '/\$pageMatrix\s*=\s*\[.*?\];\s*(?=\/\/ 2\. 营销文案池)/s',
    $newPageMatrix,
    $posterContent,
    1,
    $replaceCount
);

if ($replaceCount !== 1) {
    exit("错误：未能定位 {$targetFile} 中的 \$pageMatrix 数据块，请检查文件结构。\n");
}

file_put_contents($targetFile, $newPosterContent);

echo "已更新 {$targetFile} 中的 \$pageMatrix 数据。\n";
?>