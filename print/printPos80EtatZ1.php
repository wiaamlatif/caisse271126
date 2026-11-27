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
//=======================================================
//=======================================================
require_once '..\include\database.php';

$sql = " SELECT tickets.id_user,                                       
                tickets.id_z,
                tickets.total_ticket,
                users.id_user,
                users.first_name,            
                etat_z.nr_etatZ,
                etat_z.nr_tk_debut,
                etat_z.nr_tk_fin,  
                etat_z.total_z                   
            FROM
                `tickets`
            INNER JOIN etat_z         ON etat_z.id_z  = tickets.id_z
            INNER JOIN users          ON users.id_user = tickets.id_user
            WHERE tickets.id_z = $idZ  
            ORDER BY
                tickets.id_z,
                tickets.id_user;";

$result = mysqli_query($conn, $sql);

$items = mysqli_fetch_all($result, MYSQLI_ASSOC);


$listLignes = [];
foreach ($items as $item) {

    $ligne = [
        'id_user'       => $item['id_user'],
        'first_name'    => $item['first_name'],
        'nr_etatZ'      => $item['nr_etatZ'],
        'nr_tk_debut'   => $item['nr_tk_debut'],
        'nr_tk_fin'     => $item['nr_tk_fin'],
        'total_z'       => $item['total_z'],
        'total_ticket'  => $item['total_ticket']

    ];

    array_push($listLignes, $ligne);
}


//extraire users
$listUsers = [];
$somUser = [];
foreach ($listLignes as $ligne) {

    $idUser = $ligne['id_user'];
    $listUsers[$idUser] = [$ligne['id_user'], $ligne['first_name']];
    $somUser[$idUser] = 0;
}


foreach ($listUsers as $user) { //1

    $idUser = $user[0];
    foreach ($listLignes as $ligne) {

        if ($ligne['id_user'] == $user[0]) {

            $somUser[$idUser] += $ligne['total_ticket'];
        }
    }
}

$lines = [];
foreach ($listUsers as $user) { //1

    $idUser = $user[0];
    $firstName = $user[1];
    $totalUser = $somUser[$idUser];

    $dataUser = [
        'idUser' => $idUser,
        'firstName' => $firstName,
        'somUser' => $totalUser
    ];

    array_push($lines, $dataUser);
} //1

//=======================================================
//=======================================================

if (!$lines) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Etat Z not found']);
    exit;
}

//=======================================================

function pos80Text(string $text): string
{
    $converted = iconv('UTF-8', 'CP437//TRANSLIT//IGNORE', $text);
    return $converted === false ? '' : $converted;
}

function pos80Line(string $text = ''): string
{
    return pos80Text($text) . "\n";
}

//===================( Entete Z )=================

$NrEtatZ   = $listLignes[0]['nr_etatZ'];
$nrTkDebut = $listLignes[0]['nr_tk_debut'];
$nrTkFin   = $listLignes[0]['nr_tk_fin'];

$totalZ    = $listLignes[0]['total_z'];


$printData = "\x1B\x40\x1B\x61\x01";
$printData .= "\x1B\x45\x01";
$printData .= "\x1D\x21\x11" . pos80Line('CAFE LA PASSERELLE') . "\x1D\x21\x00";
$printData .= str_repeat("\n", 1); //saut de  lignes

$printData .= "\x1D\x21\x10" .  pos80Line('Etat Z Nr : ' . $NrEtatZ) . "\x1D\x21\x00";
$printData .= "\x1D\x21\x10" .  pos80Line(date('d/m/Y H:i')) . "\x1D\x21\x00";
$printData .= "\x1B\x45\x00";

$printData .= "\x1B\x45\x01";
$printData .= pos80Line(sprintf('Ticket Du :%8s Au: %8s', $nrTkDebut, $nrTkFin));
$printData .= "\x1B\x45\x00";

$printData .= pos80Line(str_repeat('-', 48));
$printData .= "\x1B\x61\x00" . pos80Line('Vente par serveur : ') . "\x1B\x61\x01";
$printData .= pos80Line(str_repeat('-', 48));

$printData .= "\x1B\x61\x00";

foreach ($lines as $line) {
    $idUser  = (int) $line['idUser'];
    $firstName = (string) $line['firstName'];
    $somUser = substr(pos80Text((string) $line['somUser']), 0, 28);
    $printData .= pos80Line(sprintf('%d-%-28s %7.2f', $idUser, $firstName, $somUser));
}

$printData .= pos80Line(str_repeat('-', 48));

$printData .= "\x1B\x61\x01" . "\x1B\x45\x01";
$printData .= "\x1D\x21\x10" . pos80Line(sprintf('TOTAL : %.2f', (float) $totalZ)) . "\x1D\x21\x00" . "\n";
$printData .= "\x1B\x61\x00" . "\x1B\x45\x00";


//$printData .= str_repeat("\n", 10); //saut de 8 lignes
//==============================================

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
