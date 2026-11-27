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

//=================================================
//=================================================
//====( HERE DATA FROM DATABASE )==================
//====( This is an example for data ...)
//=================================================
//=================================================


require_once '../include/database.php';

$sql = "SELECT * FROM tickets 
    INNER JOIN users ON tickets.id_user = users.id_user 
         WHERE tickets.id_z = '$idZ'
      ORDER BY tickets.id_user,
               tickets.nr_ticket ASC";


$result = mysqli_query($conn, $sql);

$userTickets = mysqli_fetch_all($result, MYSQLI_ASSOC);


$listUsers = [];
foreach ($userTickets as $userTicket) {

    $idUser = $userTicket['id_user'];

    $listUsers[$idUser] =  $userTicket['first_name'];
}

/*
foreach ($listUsers as $user) { //1

    echo $user . "============</br>";
    foreach ($userTickets as $userTicket) { //2

        if ($userTicket['first_name'] == $user) {

            echo $userTicket['id_ticket'] . "</br>";
            echo $userTicket['first_name'] . "</br>";
            echo $userTicket['nr_ticket'] . "</br>";
            echo $userTicket['ticket_created_at'] . "</br>";
            echo $userTicket['total_ticket'] . "</br>";
            echo "-------------------------------" . "</br>";
        }
    } //2

    echo "=================================" . "</br>";
} //1

*/

//================================================
//================================================

/*
$printData = "\x1B\x61\x01";

$printData .= "\x1B\x61\x00"; //align Left
$printData .= "\x1B\x45\x00"; //Desactiver bold


foreach ($listUsers as $user) { //1

    $somUser = 0;
    $printData .= pos80Line(str_repeat('-', 48));
    $printData .= pos80Line(sprintf('%-28s', $user));
    foreach ($userTickets as $userTicket) { //2

        if ($userTicket['first_name'] == $user) {

            $somUser += $userTicket['total_ticket'];
            $idTk = $userTicket['id_ticket'];
            $nRTk = (string)$userTicket['nr_ticket'];

            $time = $userTicket['ticket_created_at'];
            $time = substr(pos80Text((string) $time), 10, 15);

            $totalTicket = $userTicket['total_ticket'];

            $printData .= pos80Line(sprintf('%d %-8s %5s %7.2f', $idTk, $nRTk, $time, $totalTicket));
        }
    } //2


} //1
*/

$printData = "\x1B\x61\x01";
//=======(Empty Data)
//=======( No things to print !...)
//=======( No things to print !...)

$printData .= str_repeat("\n", 10); //saut de 8 lignes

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
