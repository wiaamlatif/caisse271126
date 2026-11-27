<?php
set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }

    throw new ErrorException($message, 0, $severity, $file, $line);
});
set_exception_handler(static function (Throwable $error): void {
    http_response_code(500);
    echo json_encode(
        ['ok' => false, 'error' => $error->getMessage()],
        JSON_INVALID_UTF8_SUBSTITUTE
    );
});



$request = json_decode(file_get_contents('php://input'), true);
$idZ = filter_var($request['idZ'] ?? null, FILTER_VALIDATE_INT);
if ($idZ === false || $idZ === null || $idZ < 1) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid ticket number']);
    exit;
}

//=========================================================================================
$somCategory = [];
$listPrice = [];
$somQuantity = [];
$somProduct = [];

require_once '../include/database.php';

$sql = "SELECT
            lignes_ticket.id_ligne_ticket,
            lignes_ticket.id_product,
            lignes_ticket.quantity,
            lignes_ticket.id_z,           
            categories.id_category,
            categories.name_category,                        
            products.name_product,
            products.price                                              
        FROM
            lignes_ticket
        INNER JOIN tickets ON tickets.id_ticket = lignes_ticket.id_ticket
        INNER JOIN etat_z  ON      etat_z.id_z  = tickets.id_z
        INNER JOIN products ON lignes_ticket.id_product = products.id_product
        INNER JOIN categories ON categories.id_category = products.id_category
        WHERE
            lignes_ticket.id_z =  $idZ 
        ORDER BY
            categories.id_category,
            lignes_ticket.id_product;";

$result = mysqli_query($conn, $sql);

$items = mysqli_fetch_all($result, MYSQLI_ASSOC);

//=======================================================
//=======================================================


//Extraire les categories
$listCategory = [];
foreach ($items as $item) {

    $idCategory = $item['id_category'];
    $listCategory[$idCategory] = $item['name_category'];
}


//somCategory
foreach ($listCategory as $category) { //1

    $somCategory[$category] = 0;
    foreach ($items as $item) { //2

        $nameCategory = $item['name_category'];
        if ($nameCategory == $category) {

            $quantity = $item['quantity'];
            $price = $item['price'];
            $totalItem = $quantity * $price;

            $somCategory[$category] += $totalItem;
        }
    } //2   
} //1


$totalCategories = 0;
foreach ($listCategory as $category) { //1

    $totalCategories += $somCategory[$category];
}


$categoriesList = [];
foreach ($listCategory as $category) { //1

    $element = [
        'nameCategory'    => $category,
        'totalCategory'   => $somCategory[$category],
        'totalCategories' => $totalCategories
    ];

    array_push($categoriesList, $element);
} //1

//=======================================================
//=================( Vente Products )============
//=======================================================

//Extraire les produits
$listProducts = [];
foreach ($items as $item) {

    $idProduct = $item['id_product'];
    $listProducts[$idProduct] = [$item['name_category'], $item['name_product']];
}


//somProduct, somQuantity, price,   
foreach ($listProducts as $product) { //1

    $somProduct[$product[1]] = 0;
    $somQuantity[$product[1]] = 0;
    foreach ($items as $item) { //2

        $nameProduct = $item['name_product'];
        if ($nameProduct == $product[1]) {

            $listPrice[$product[1]] = $item['price'];

            $somQuantity[$product[1]] += $item['quantity'];

            $totalItem = $item['price'] * $item['quantity'];

            $somProduct[$product[1]] += $totalItem;

            //   echo $item['name_product']."...".$item['quantity']."....".$item['total_ligne']."<br>";
        } //if     
    } //2  
    // echo  $product."...".$price[$product]
    //               ."...".$somQuantity[$product]
    //               ."...".$somProduct[$product]."<br>";              
} //1

$lines = [];
foreach ($listProducts as $product) {

    $product = [
        'totalCategories' => $totalCategories,
        'nameCategory' => $product[0],
        'somCategory' => $somCategory[$product[0]],
        'nameProduct' => $product[1],
        'price' => $listPrice[$product[1]],
        'quantity' => $somQuantity[$product[1]],
        'totalItem' => $somProduct[$product[1]]
    ];

    array_push($lines, $product);
}

/*
$nameCategory = "";
foreach ($productsList as $product) {

    if ($product['nameCategory'] != $nameCategory) {

        echo $product['nameCategory'] . "</br>";
        echo str_repeat("-", strlen($product['nameCategory']) + 3) . "</br>";
    }

    $name     = $product['nameProduct'];
    $quantity = $product['quantity'];
    $price = $product['price'];
    $totalItem = $product['totalItem'];

    $nameCategory = $product['nameCategory'];

    echo sprintf('%-28s %2sx%5.2f %7.2f', $name, $quantity, $price, $totalItem) . "</br>";
}

*/
//=========================================================================================

function pos80Text(string $text): string
{
    $converted = iconv('UTF-8', 'CP437//TRANSLIT//IGNORE', $text);
    return $converted === false ? '' : $converted;
}

function pos80Line(string $text = ''): string
{
    return pos80Text($text) . "\n";
}

//===========( Vente par produit )==============

$printData = "\x1B\x61\x01";

$printData .= "\x1B\x61\x00"; //align Left
$printData .= "\x1B\x45\x00"; //Desactiver bold

$totalCategories = null;
$currentCategory = "";

foreach ($lines as $product) {


    $nameCategory  = (string) $product['nameCategory'];
    $somCategory   = (float)  $product['somCategory'];
    $somCategories = (float)  $product['totalCategories'];
    $nameProduct   = (string) $product['nameProduct'];
    $price     = (float)  $product['price'];
    $quantity = (int) $product['quantity'];
    $totalItem = (float)  $product['totalItem'];
    $totalCategories = $product['totalCategories'];


    if ($quantity < 10) {
        $quantity = "0" . (string)$quantity;
    }


    if ($currentCategory != $nameCategory) {

        $printData .= pos80Line(str_repeat('-', 48));
        $printData .= "\x1D\x21\x01" . "\x1B\x45\x01";
        $printData .= pos80Line(sprintf(' %28s %7.2f ', $nameCategory, $somCategory));
        $printData .= "\x1D\x21\x00" . "\x1B\x45\x00";
        $printData .= pos80Line(str_repeat('-', 48));
    }

    $currentCategory = $nameCategory;

    $name = substr(pos80Text((string) $product['nameProduct']), 0, 28);
    $printData .= "\x1B\x61\x00";
    $printData .= pos80Line(sprintf('%-28s %4sx%5.2f %7.2f', $name, $quantity, $price, $totalItem));
} //foreach


$labelTotal = 'Total Categories :';

$printData .= pos80Line(str_repeat('-', 48));
$printData .= "\x1D\x21\x01" . "\x1B\x45\x01";
$printData .= pos80Line(sprintf(' %28s %7.2f ', $labelTotal, $totalCategories));
$printData .= "\x1D\x21\x00" . "\x1B\x45\x00";
$printData .= pos80Line(str_repeat('-', 48));

// $printData .= str_repeat("\n", 10); //saut de 8 lignes

//==============================================
// $printData .= "\n";

$printerName = 'POS-80';
$payload = base64_encode($printData);
$script = <<<'POWERSHELL'
$ProgressPreference = 'SilentlyContinue'
Add-Type -TypeDefinition @'
using System;
using System.Runtime.InteropServices;
public static class RawPrinter {
    [StructLayout(LayoutKind.Sequential, CharSet = CharSet.Unicode)]
    public class DOCINFO {
        [MarshalAs(UnmanagedType.LPWStr)] public string pDocName;
        [MarshalAs(UnmanagedType.LPWStr)] public string pOutputFile;
        [MarshalAs(UnmanagedType.LPWStr)] public string pDataType;
    }
    [DllImport("winspool.drv", SetLastError = true, CharSet = CharSet.Unicode)] static extern bool OpenPrinter(string n, out IntPtr p, IntPtr d);
    [DllImport("winspool.drv", SetLastError = true)] static extern bool ClosePrinter(IntPtr p);
    [DllImport("winspool.drv", SetLastError = true, CharSet = CharSet.Unicode)] static extern int StartDocPrinter(IntPtr p, int l, DOCINFO i);
    [DllImport("winspool.drv", SetLastError = true)] static extern bool EndDocPrinter(IntPtr p);
    [DllImport("winspool.drv", SetLastError = true)] static extern bool StartPagePrinter(IntPtr p);
    [DllImport("winspool.drv", SetLastError = true)] static extern bool EndPagePrinter(IntPtr p);
    [DllImport("winspool.drv", SetLastError = true)] static extern bool WritePrinter(IntPtr p, byte[] b, int c, out int w);
    public static void Send(string n, byte[] b) {
        IntPtr p;
        if (!OpenPrinter(n, out p, IntPtr.Zero)) throw new Exception("Cannot open printer: " + n);
        try {
            DOCINFO i = new DOCINFO(); i.pDocName = "POS-80 ticket"; i.pDataType = "RAW";
            if (StartDocPrinter(p, 1, i) == 0) throw new Exception("Cannot start print job");
            try {
                if (!StartPagePrinter(p)) throw new Exception("Cannot start print page");
                try { int w; if (!WritePrinter(p, b, b.Length, out w) || w != b.Length) throw new Exception("Cannot write to printer"); }
                finally { EndPagePrinter(p); }
            } finally { EndDocPrinter(p); }
        } finally { ClosePrinter(p); }
    }
}
'@
try {
    [RawPrinter]::Send('__PRINTER__', [Convert]::FromBase64String('__PAYLOAD__'))
} catch {
    [Console]::Error.WriteLine($_.Exception.Message)
    exit 1
}
POWERSHELL;

$script = str_replace('__PRINTER__', str_replace("'", "''", $printerName), $script);
$script = str_replace('__PAYLOAD__', $payload, $script);
$encodedCommand = base64_encode(mb_convert_encoding($script, 'UTF-16LE', 'UTF-8'));
$pipes = [];
$process = proc_open(
    [
        'powershell.exe',
        '-NoProfile',
        '-NonInteractive',
        '-ExecutionPolicy',
        'Bypass',
        '-EncodedCommand',
        $encodedCommand,
    ],
    [
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ],
    $pipes,
    null,
    null,
    ['bypass_shell' => true]
);
$stdout = stream_get_contents($pipes[1]);
$stderr = stream_get_contents($pipes[2]);
fclose($pipes[1]);
fclose($pipes[2]);
$exitCode = proc_close($process);

if ($exitCode === 0) {
    echo json_encode(['ok' => true]);
    exit;
}

$errorOutput = trim($stdout . PHP_EOL . $stderr);
http_response_code(500);
echo json_encode(
    [
        'ok' => false,
        'error' => $errorOutput !== '' ? $errorOutput : 'PowerShell exited with code ' . $exitCode,
    ],
    JSON_INVALID_UTF8_SUBSTITUTE
);
