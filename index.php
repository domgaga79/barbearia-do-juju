<?php
/**
 * Landing Page - Barbearia do Juju
 * Arquivo sugerido para substituir/usar como index.php
 * Ajuste apenas os dados abaixo antes de publicar.
 */
$nomeBarbearia   = 'Barbearia do Juju';
$slogan          = 'Agendamento simples, corte no horário e atendimento de confiança.';
$localizacao     = 'Mata das Covas - Campo de Avião';
$urlSite         = 'https://barbeariadojuju.bacuridigital.com/index.php';
$baseUrl         = 'https://barbeariadojuju.bacuridigital.com';
$whatsappNumero  = '5575999731585'; // WhatsApp da barbearia. Ex.: 5575999731585
$instagramUrl    = '#'; // TODO: substitua pelo Instagram real, se houver.
$marcaEmoji      = '✂️';
$faviconSvg      = $urlSite . '?asset=icon';
$appleTouchIcon  = $urlSite . '?asset=icon';
$ogImage         = $urlSite . '?asset=og';

if (isset($_GET['asset'])) {
    $asset = (string) $_GET['asset'];

    if ($asset === 'icon') {
        header('Content-Type: image/svg+xml; charset=UTF-8');
        header('Cache-Control: public, max-age=604800');
        echo '<?xml version="1.0" encoding="UTF-8"?>';
        ?>
<svg xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512">
    <rect width="512" height="512" rx="120" fill="#090909"/>
    <circle cx="256" cy="256" r="184" fill="#d8a742" opacity="0.96"/>
    <circle cx="256" cy="256" r="150" fill="#111111"/>
    <text x="256" y="304" text-anchor="middle" font-size="188" font-family="Apple Color Emoji, Segoe UI Emoji, Noto Color Emoji, sans-serif"><?= htmlspecialchars($marcaEmoji, ENT_QUOTES, 'UTF-8') ?></text>
</svg>
        <?php
        exit;
    }

    if ($asset === 'og') {
        header('Content-Type: image/svg+xml; charset=UTF-8');
        header('Cache-Control: public, max-age=604800');
        echo '<?xml version="1.0" encoding="UTF-8"?>';
        ?>
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="630" viewBox="0 0 1200 630">
    <defs>
        <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#090909"/>
            <stop offset="0.55" stop-color="#17120a"/>
            <stop offset="1" stop-color="#d8a742"/>
        </linearGradient>
        <radialGradient id="glow" cx="24%" cy="18%" r="70%">
            <stop offset="0" stop-color="#f4cf79" stop-opacity="0.42"/>
            <stop offset="1" stop-color="#f4cf79" stop-opacity="0"/>
        </radialGradient>
    </defs>
    <rect width="1200" height="630" fill="url(#bg)"/>
    <rect width="1200" height="630" fill="url(#glow)"/>
    <circle cx="228" cy="315" r="142" fill="#f4cf79" opacity="0.96"/>
    <circle cx="228" cy="315" r="112" fill="#111111"/>
    <text x="228" y="365" text-anchor="middle" font-size="156" font-family="Apple Color Emoji, Segoe UI Emoji, Noto Color Emoji, sans-serif"><?= htmlspecialchars($marcaEmoji, ENT_QUOTES, 'UTF-8') ?></text>
    <text x="420" y="258" fill="#fff8e8" font-size="74" font-weight="900" font-family="Inter, Arial, sans-serif">Barbearia do Juju</text>
    <text x="420" y="330" fill="#f4cf79" font-size="38" font-weight="800" font-family="Inter, Arial, sans-serif">Agendamento online</text>
    <text x="420" y="392" fill="#f8f5ec" font-size="31" font-family="Inter, Arial, sans-serif">Corte, barba e atendimento com hora marcada.</text>
    <rect x="420" y="438" width="344" height="58" rx="29" fill="#f4cf79"/>
    <text x="592" y="477" text-anchor="middle" fill="#15100a" font-size="25" font-weight="900" font-family="Inter, Arial, sans-serif">Agende seu horário</text>
</svg>
        <?php
        exit;
    }
}

$servicos = [
    'Corte Simples',
    'Degradê (Fade)',
    'Buzz Cut (Raspado)',
    'Mullet Moderno',
    'Texturizado (Médio)',
    'Pompadour Moderno',
    'Side Part (Corte Social)',
    'Moicano Degradê (Faux Hawk)',
    'Crespo com Fade',
    'Barba',
    'Cabelo + Barba',
];

$horarios = [
    '08:00', '08:40', '09:20', '10:00', '10:40', '11:20',
    '13:00', '13:40', '14:20', '15:00', '15:40', '16:20', '17:00', '17:40'
];

$mensagemWhatsappBase = 'Olá! Quero agendar um horário na ' . $nomeBarbearia . '.';

date_default_timezone_set('America/Bahia');

$precos = [
    'Corte Simples' => 30.00,
    'Degradê (Fade)' => 30.00,
    'Buzz Cut (Raspado)' => 30.00,
    'Mullet Moderno' => 30.00,
    'Texturizado (Médio)' => 30.00,
    'Pompadour Moderno' => 30.00,
    'Side Part (Corte Social)' => 30.00,
    'Moicano Degradê (Faux Hawk)' => 30.00,
    'Crespo com Fade' => 30.00,
    'Barba' => 20.00,
    'Cabelo + Barba' => 45.00,
];

if (!function_exists('juju_h')) {
    function juju_h($valor) {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}

$alerta = null;
$alertaTipo = 'info';
$agendaItens = [];
$ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '';

$formValues = [
    'cliente' => '',
    'telefone' => '',
    'servico' => '',
    'data' => '',
    'horario' => '',
];

$configPath = __DIR__ . '/config.php';
$dbDisponivel = false;
$dbErro = null;

if (is_file($configPath)) {
    require_once $configPath;
    $dbDisponivel = isset($conn) && $conn instanceof mysqli;

    if ($dbDisponivel) {
        $conn->set_charset('utf8mb4');
    }
} else {
    $dbErro = 'Arquivo config.php não encontrado. O agendamento no banco depende desse arquivo.';
}

function redirecionarAgendamento($status) {
    header('Location: index.php?agendamento=' . urlencode($status) . '#agendamento');
    exit;
}

if (isset($_GET['agendamento'])) {
    $statusAgendamento = (string) $_GET['agendamento'];

    if ($statusAgendamento === 'ok') {
        $alerta = '✂️ Agendamento salvo com sucesso na Barbearia do Juju.';
        $alertaTipo = 'success';
    } elseif ($statusAgendamento === 'cancelado') {
        $alerta = 'Agendamento desmarcado com sucesso.';
        $alertaTipo = 'success';
    }
}

if ($dbErro && !$alerta) {
    $alerta = $dbErro;
    $alertaTipo = 'danger';
}

try {
    if ($dbDisponivel && isset($_GET['cancelar'])) {
        $idCancelar = filter_input(INPUT_GET, 'cancelar', FILTER_VALIDATE_INT);

        if ($idCancelar) {
            $stmtCancelar = $conn->prepare('DELETE FROM agendamentos WHERE id = ? AND ip_cliente = ?');
            $stmtCancelar->bind_param('is', $idCancelar, $ipUsuario);
            $stmtCancelar->execute();
            $stmtCancelar->close();

            redirecionarAgendamento('cancelado');
        }
    }

    if ($dbDisponivel && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agendar'])) {
        $formValues = [
            'cliente' => trim((string) ($_POST['cliente'] ?? '')),
            'telefone' => trim((string) ($_POST['telefone'] ?? '')),
            'servico' => trim((string) ($_POST['servico'] ?? '')),
            'data' => trim((string) ($_POST['data'] ?? '')),
            'horario' => trim((string) ($_POST['hora'] ?? ($_POST['horario'] ?? ''))),
        ];

        $cliente = $formValues['cliente'];
        $telefone = $formValues['telefone'];
        $servico = $formValues['servico'];
        $data = $formValues['data'];
        $hora = $formValues['horario'];

        if ($cliente === '' || $telefone === '' || $servico === '' || $data === '' || $hora === '') {
            $alerta = 'Preencha nome, WhatsApp, serviço, data e horário para confirmar.';
            $alertaTipo = 'danger';
        } elseif (!isset($precos[$servico])) {
            $alerta = 'Serviço inválido. Selecione uma opção da lista.';
            $alertaTipo = 'danger';
        } elseif (!in_array($hora, $horarios, true)) {
            $alerta = 'Horário inválido. Selecione um horário disponível na grade.';
            $alertaTipo = 'danger';
        } else {
            $dataHoraAgendamento = DateTime::createFromFormat('Y-m-d H:i', $data . ' ' . $hora);
            $agora = new DateTime('now');

            if (!$dataHoraAgendamento || $dataHoraAgendamento <= $agora) {
                $alerta = 'Erro: escolha uma data e um horário futuros.';
                $alertaTipo = 'danger';
            } else {
                $stmtCheck = $conn->prepare('SELECT id FROM agendamentos WHERE data_agendamento = ? AND horario_agendamento = ? LIMIT 1');
                $stmtCheck->bind_param('ss', $data, $hora);
                $stmtCheck->execute();
                $resultadoCheck = $stmtCheck->get_result();
                $ocupado = $resultadoCheck && $resultadoCheck->num_rows > 0;
                $stmtCheck->close();

                if ($ocupado) {
                    $alerta = 'Ops! Este horário já está ocupado. Escolha outro horário.';
                    $alertaTipo = 'danger';
                } else {
                    $valor = (float) $precos[$servico];

                    $stmt = $conn->prepare('INSERT INTO agendamentos (cliente, telefone, servico, valor, data_agendamento, horario_agendamento, ip_cliente) VALUES (?, ?, ?, ?, ?, ?, ?)');
                    $stmt->bind_param('sssdsss', $cliente, $telefone, $servico, $valor, $data, $hora, $ipUsuario);
                    $stmt->execute();
                    $stmt->close();

                    redirecionarAgendamento('ok');
                }
            }
        }
    }

    if ($dbDisponivel) {
        $resultadoAgenda = $conn->query("SELECT id, cliente, telefone, servico, valor, data_agendamento, horario_agendamento, ip_cliente FROM agendamentos WHERE data_agendamento >= CURDATE() ORDER BY data_agendamento ASC, horario_agendamento ASC");

        if ($resultadoAgenda) {
            while ($row = $resultadoAgenda->fetch_assoc()) {
                $agendaItens[] = $row;
            }
            $resultadoAgenda->free();
        }
    }
} catch (Throwable $e) {
    $alerta = 'Não foi possível processar o agendamento agora. Detalhe técnico: ' . $e->getMessage();
    $alertaTipo = 'danger';
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($nomeBarbearia) ?> | Agendamento online</title>
    <meta name="description" content="Agende seu horário na <?= htmlspecialchars($nomeBarbearia) ?>. Corte, barba, degradê, cabelo + barba e atendimento organizado em Mata das Covas - Campo de Avião.">
    <meta name="theme-color" content="#111111">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= htmlspecialchars($urlSite) ?>">
    <link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars($faviconSvg) ?>">
    <link rel="shortcut icon" href="<?= htmlspecialchars($faviconSvg) ?>">
    <link rel="apple-touch-icon" href="<?= htmlspecialchars($appleTouchIcon) ?>">

    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="<?= htmlspecialchars($nomeBarbearia) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($nomeBarbearia) ?> | Agendamento online">
    <meta property="og:description" content="Escolha o serviço, selecione o horário e agende seu atendimento com praticidade.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($urlSite) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
    <meta property="og:image:secure_url" content="<?= htmlspecialchars($ogImage) ?>">
    <meta property="og:image:type" content="image/svg+xml">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($nomeBarbearia) ?> | Agendamento online">
    <meta name="twitter:description" content="Agende seu corte ou barba de forma rápida e organizada.">
    <meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>">

    <style>
        :root {
            --bg: #090909;
            --bg-2: #111111;
            --card: rgba(255, 255, 255, .075);
            --card-strong: rgba(255, 255, 255, .12);
            --text: #f8f5ec;
            --muted: #b8b1a4;
            --gold: #d8a742;
            --gold-2: #f4cf79;
            --line: rgba(255, 255, 255, .14);
            --danger: #ff6b6b;
            --success: #44d07b;
            --shadow: 0 24px 70px rgba(0, 0, 0, .38);
            --radius: 28px;
            --container: 1180px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(216, 167, 66, .18), transparent 34rem),
                radial-gradient(circle at top right, rgba(255, 255, 255, .08), transparent 28rem),
                linear-gradient(180deg, #080808 0%, #111111 48%, #080808 100%);
            min-height: 100vh;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .container {
            width: min(var(--container), calc(100% - 32px));
            margin-inline: auto;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 40;
            backdrop-filter: blur(18px);
            background: rgba(9, 9, 9, .78);
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .nav {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--gold), #7b5418);
            color: #15100a;
            font-size: 24px;
            box-shadow: 0 12px 34px rgba(216, 167, 66, .24);
            flex: 0 0 auto;
        }


        .brand strong {
            display: block;
            line-height: 1.1;
            font-size: 1.02rem;
            letter-spacing: -.02em;
        }

        .brand span {
            color: var(--muted);
            font-size: .82rem;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
            color: #ded7c8;
            font-size: .94rem;
        }

        .nav-links a {
            opacity: .88;
            transition: .2s ease;
        }

        .nav-links a:hover {
            color: var(--gold-2);
            opacity: 1;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            border: 0;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 18px;
            border-radius: 999px;
            font-weight: 800;
            line-height: 1;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease, background .2s ease;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            color: #17120a;
            background: linear-gradient(135deg, var(--gold-2), var(--gold));
            box-shadow: 0 14px 36px rgba(216, 167, 66, .28);
        }

        .btn-primary:hover {
            box-shadow: 0 20px 50px rgba(216, 167, 66, .38);
        }

        .btn-outline {
            color: var(--text);
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .06);
        }

        .btn-outline:hover {
            border-color: rgba(216, 167, 66, .48);
            background: rgba(216, 167, 66, .09);
        }

        .menu-toggle {
            display: none;
            width: 44px;
            height: 44px;
            border-radius: 14px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .07);
            color: var(--text);
            font-size: 1.2rem;
        }

        .hero {
            padding: 84px 0 54px;
            overflow: hidden;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.03fr .97fr;
            gap: 48px;
            align-items: center;
        }

        .eyebrow {
            width: fit-content;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border: 1px solid rgba(216, 167, 66, .32);
            border-radius: 999px;
            color: #f3d995;
            background: rgba(216, 167, 66, .10);
            font-weight: 800;
            font-size: .82rem;
            letter-spacing: .01em;
        }

        .hero h1 {
            margin: 22px 0 18px;
            font-size: clamp(2.45rem, 5.8vw, 5.45rem);
            line-height: .95;
            letter-spacing: -.075em;
        }

        .hero h1 span {
            color: var(--gold-2);
        }

        .hero p {
            margin: 0;
            color: #d8d1c4;
            font-size: clamp(1.02rem, 1.7vw, 1.28rem);
            line-height: 1.72;
            max-width: 680px;
        }

        .hero-actions {
            margin-top: 28px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .trust-row {
            margin-top: 28px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            max-width: 680px;
        }

        .trust-item {
            border: 1px solid var(--line);
            border-radius: 20px;
            background: rgba(255, 255, 255, .055);
            padding: 14px;
        }

        .trust-item strong {
            display: block;
            color: #fff;
            font-size: .96rem;
            margin-bottom: 4px;
        }

        .trust-item span {
            color: var(--muted);
            font-size: .84rem;
        }

        .showcase {
            position: relative;
            min-height: 560px;
        }

        .barber-card {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 36px;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, .12), rgba(255, 255, 255, .045)),
                radial-gradient(circle at 20% 20%, rgba(216, 167, 66, .22), transparent 18rem);
            box-shadow: var(--shadow);
            overflow: hidden;
            padding: 24px;
        }

        .barber-hero-art {
            min-height: 330px;
            border-radius: 28px;
            display: grid;
            place-items: center;
            background:
                linear-gradient(135deg, rgba(216, 167, 66, .32), rgba(255, 255, 255, .04)),
                repeating-linear-gradient(135deg, rgba(255,255,255,.055) 0 9px, transparent 9px 18px),
                #151515;
            border: 1px solid rgba(255, 255, 255, .11);
            position: relative;
        }

        .barber-hero-art::before,
        .barber-hero-art::after {
            content: '';
            position: absolute;
            width: 160px;
            height: 160px;
            border-radius: 999px;
            background: rgba(216, 167, 66, .18);
            filter: blur(8px);
        }

        .barber-hero-art::before {
            left: -55px;
            top: -55px;
        }

        .barber-hero-art::after {
            right: -65px;
            bottom: -65px;
        }

        .barber-symbol {
            width: 190px;
            height: 190px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 5.8rem;
            color: #15100a;
            background: linear-gradient(135deg, var(--gold-2), var(--gold));
            box-shadow: 0 26px 80px rgba(0, 0, 0, .35);
            position: relative;
            z-index: 2;
        }

        .agenda-panel {
            margin-top: 16px;
            display: grid;
            gap: 12px;
        }

        .agenda-line {
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 12px;
            align-items: center;
            padding: 14px;
            border-radius: 20px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .09);
        }

        .agenda-line .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--success);
            box-shadow: 0 0 0 5px rgba(68, 208, 123, .12);
        }

        .agenda-line strong {
            display: block;
            font-size: .94rem;
        }

        .agenda-line small {
            display: block;
            color: var(--muted);
            margin-top: 2px;
        }

        .status-pill {
            padding: 7px 10px;
            border-radius: 999px;
            color: #1b1305;
            font-weight: 900;
            background: var(--gold-2);
            font-size: .76rem;
        }

        .floating-badge {
            position: absolute;
            right: -18px;
            top: 70px;
            border: 1px solid rgba(216, 167, 66, .36);
            border-radius: 22px;
            background: rgba(12, 12, 12, .92);
            box-shadow: var(--shadow);
            padding: 16px;
            width: 195px;
        }

        .floating-badge strong {
            display: block;
            color: var(--gold-2);
            font-size: 1.2rem;
            margin-bottom: 4px;
        }

        .floating-badge span {
            color: var(--muted);
            font-size: .88rem;
        }

        section {
            padding: 74px 0;
        }

        .section-head {
            max-width: 760px;
            margin-bottom: 30px;
        }

        .section-kicker {
            color: var(--gold-2);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .12em;
            font-size: .76rem;
        }

        .section-head h2 {
            margin: 10px 0 12px;
            font-size: clamp(2rem, 4vw, 3.25rem);
            line-height: 1.02;
            letter-spacing: -.055em;
        }

        .section-head p {
            margin: 0;
            color: #d6cec0;
            line-height: 1.7;
            font-size: 1.02rem;
        }

        .grid-4,
        .grid-3,
        .grid-2 {
            display: grid;
            gap: 16px;
        }

        .grid-4 {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .grid-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .feature-card,
        .service-card,
        .step-card,
        .glass-card {
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--card);
            padding: 22px;
            box-shadow: 0 18px 44px rgba(0, 0, 0, .16);
        }

        .feature-card .icon,
        .service-card .icon,
        .step-card .number {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: rgba(216, 167, 66, .14);
            color: var(--gold-2);
            font-weight: 900;
            margin-bottom: 16px;
            font-size: 1.2rem;
        }

        .feature-card h3,
        .service-card h3,
        .step-card h3,
        .glass-card h3 {
            margin: 0 0 10px;
            font-size: 1.05rem;
            letter-spacing: -.02em;
        }

        .feature-card p,
        .service-card p,
        .step-card p,
        .glass-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.58;
            font-size: .94rem;
        }

        .services-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .service-pill {
            border: 1px solid rgba(216, 167, 66, .22);
            color: #f2dec0;
            background: rgba(216, 167, 66, .08);
            padding: 10px 13px;
            border-radius: 999px;
            font-weight: 800;
            font-size: .9rem;
        }

        .schedule-wrap {
            display: grid;
            grid-template-columns: .95fr 1.05fr;
            gap: 22px;
            align-items: start;
        }

        .form-card {
            border: 1px solid rgba(216, 167, 66, .28);
            border-radius: 34px;
            background:
                linear-gradient(180deg, rgba(216, 167, 66, .11), rgba(255, 255, 255, .055)),
                rgba(255, 255, 255, .055);
            box-shadow: var(--shadow);
            padding: 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 14px;
        }

        .field {
            display: grid;
            gap: 7px;
            grid-column: span 6;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field-date {
            grid-column: span 4;
        }

        .field-time {
            grid-column: span 8;
        }

        label {
            color: #f2dec0;
            font-size: .86rem;
            font-weight: 900;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 18px;
            outline: none;
            background: rgba(0, 0, 0, .26);
            color: var(--text);
            padding: 14px 14px;
            font: inherit;
            min-height: 50px;
        }

        select option {
            background: #141414;
            color: #fff;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: rgba(216, 167, 66, .75);
            box-shadow: 0 0 0 4px rgba(216, 167, 66, .13);
        }

        .times-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 8px;
        }

        .time-option {
            position: relative;
            width: 100%;
        }

        .time-option input {
            position: absolute;
            opacity: 0;
            inset: 0;
            cursor: pointer;
        }

        .time-option span {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 50px;
            text-align: center;
            padding: 12px 10px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, .13);
            background: rgba(0, 0, 0, .22);
            color: #eee2cf;
            font-weight: 900;
            font-size: .91rem;
        }

        .time-option input:checked + span {
            color: #161006;
            background: linear-gradient(135deg, var(--gold-2), var(--gold));
            border-color: transparent;
        }

        .form-actions {
            margin-top: 16px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .helper-text {
            margin: 12px 0 0;
            color: var(--muted);
            font-size: .88rem;
            line-height: 1.55;
        }

        .benefit-list {
            display: grid;
            gap: 12px;
        }

        .benefit-item {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 12px;
            align-items: start;
            padding: 16px;
            border-radius: 22px;
            background: rgba(255, 255, 255, .055);
            border: 1px solid rgba(255, 255, 255, .1);
        }

        .benefit-item .check {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: rgba(68, 208, 123, .16);
            color: var(--success);
            font-weight: 900;
        }

        .benefit-item strong {
            display: block;
            margin-bottom: 3px;
        }

        .benefit-item span {
            color: var(--muted);
            line-height: 1.55;
            font-size: .94rem;
        }

        .location-card {
            display: grid;
            grid-template-columns: 1fr .75fr;
            gap: 18px;
            align-items: stretch;
            border: 1px solid var(--line);
            border-radius: 34px;
            background: var(--card);
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .location-content {
            padding: 28px;
        }

        .location-content h2 {
            margin: 0 0 12px;
            font-size: clamp(1.8rem, 3vw, 2.7rem);
            letter-spacing: -.045em;
        }

        .location-content p {
            color: #d6cec0;
            line-height: 1.7;
            margin: 0 0 18px;
        }

        .map-placeholder {
            min-height: 310px;
            display: grid;
            place-items: center;
            text-align: center;
            padding: 28px;
            background:
                linear-gradient(135deg, rgba(216, 167, 66, .20), rgba(255, 255, 255, .04)),
                repeating-linear-gradient(45deg, rgba(255,255,255,.05) 0 8px, transparent 8px 16px),
                #161616;
        }

        .map-placeholder strong {
            display: block;
            font-size: 1.3rem;
            margin-bottom: 8px;
        }

        .map-placeholder span {
            color: var(--muted);
            line-height: 1.55;
        }

        .cta-final {
            border: 1px solid rgba(216, 167, 66, .30);
            border-radius: 38px;
            padding: 38px;
            text-align: center;
            background:
                radial-gradient(circle at top left, rgba(216, 167, 66, .22), transparent 20rem),
                linear-gradient(180deg, rgba(255, 255, 255, .10), rgba(255, 255, 255, .05));
            box-shadow: var(--shadow);
        }

        .cta-final h2 {
            margin: 0 auto 14px;
            max-width: 790px;
            font-size: clamp(2rem, 4vw, 3.4rem);
            letter-spacing: -.055em;
            line-height: 1.03;
        }

        .cta-final p {
            margin: 0 auto 24px;
            color: #d6cec0;
            max-width: 720px;
            line-height: 1.7;
        }

        .footer {
            padding: 34px 0;
            color: var(--muted);
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            font-size: .92rem;
        }

        .footer a {
            color: #ead19b;
        }

        .mobile-menu {
            display: none;
            padding: 0 0 16px;
        }

        .mobile-menu a {
            display: block;
            padding: 13px 4px;
            color: #eee2cf;
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .mobile-menu.open {
            display: block;
        }

        .admin-link {
            opacity: .8;
        }

        .admin-link:hover {
            opacity: 1;
            color: var(--gold-2);
        }


        .alerta-agendamento {
            border-radius: 20px;
            padding: 14px 16px;
            margin-bottom: 16px;
            border: 1px solid rgba(255, 255, 255, .14);
            font-weight: 800;
            line-height: 1.45;
        }

        .alerta-agendamento.success {
            color: #dfffe9;
            background: rgba(68, 208, 123, .13);
            border-color: rgba(68, 208, 123, .36);
        }

        .alerta-agendamento.danger {
            color: #ffe1e1;
            background: rgba(255, 107, 107, .13);
            border-color: rgba(255, 107, 107, .42);
        }

        .agenda-publica {
            margin-top: 16px;
        }

        .agenda-list {
            display: grid;
            gap: 10px;
            margin-top: 14px;
        }

        .agenda-empty {
            color: var(--muted);
            margin: 14px 0 0;
            line-height: 1.55;
        }

        .agenda-public-item {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, .11);
            border-left: 4px solid var(--gold);
            border-radius: 18px;
            background: rgba(255, 255, 255, .055);
            padding: 13px 14px;
        }

        .agenda-public-item strong {
            display: block;
            margin-bottom: 3px;
        }

        .agenda-public-item small {
            display: block;
            color: var(--muted);
            line-height: 1.45;
        }

        .agenda-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: fit-content;
            min-height: 30px;
            padding: 7px 10px;
            border-radius: 999px;
            color: #1b1305;
            background: var(--gold-2);
            font-size: .76rem;
            font-weight: 900;
            white-space: nowrap;
        }

        .agenda-badge.mine {
            color: #082012;
            background: #44d07b;
        }

        .btn-cancelar-agenda {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 11px;
            border-radius: 999px;
            color: #ffd7d7;
            border: 1px solid rgba(255, 107, 107, .46);
            background: rgba(255, 107, 107, .10);
            font-size: .78rem;
            font-weight: 900;
            white-space: nowrap;
        }

        .btn-cancelar-agenda:hover {
            background: rgba(255, 107, 107, .18);
        }

        @media (max-width: 1040px) {
            .hero-grid,
            .schedule-wrap,
            .location-card {
                grid-template-columns: 1fr;
            }

            .showcase {
                min-height: auto;
            }

            .floating-badge {
                right: 16px;
            }

            .grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .times-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .nav-links,
            .nav-actions .btn-outline,
            .nav-actions .btn-primary {
                display: none;
            }

            .menu-toggle {
                display: inline-grid;
                place-items: center;
            }

            .nav {
                min-height: 68px;
            }

            .hero {
                padding: 52px 0 36px;
            }

            .hero h1 {
                letter-spacing: -.06em;
            }

            .trust-row,
            .grid-3,
            .grid-4,
            .grid-2,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .field,
            .field.full,
            .field-date,
            .field-time {
                grid-column: 1 / -1;
            }

            section {
                padding: 54px 0;
            }

            .barber-card,
            .form-card,
            .location-content,
            .cta-final {
                padding: 20px;
                border-radius: 26px;
            }

            .barber-hero-art {
                min-height: 260px;
            }

            .barber-symbol {
                width: 150px;
                height: 150px;
                font-size: 4.3rem;
            }

            .floating-badge {
                position: static;
                width: 100%;
                margin-top: 14px;
            }

            .agenda-line {
                grid-template-columns: auto 1fr;
            }

            .status-pill {
                grid-column: 2;
                width: fit-content;
            }

            .times-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .btn {
                width: 100%;
            }

            .footer-inner {
                display: grid;
            }
        }

        @media (max-width: 420px) {
            .container {
                width: min(var(--container), calc(100% - 22px));
            }

            .brand-mark {
                width: 42px;
                height: 42px;
            }

            .brand strong {
                font-size: .96rem;
            }

            .brand span {
                font-size: .76rem;
            }

            .times-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
</head>
<body>
<header class="site-header">
    <div class="container">
        <nav class="nav" aria-label="Menu principal">
            <a href="#inicio" class="brand" aria-label="<?= htmlspecialchars($nomeBarbearia) ?>">
                <span class="brand-mark" aria-hidden="true"><?= htmlspecialchars($marcaEmoji) ?></span>
                <span>
                    <strong><?= htmlspecialchars($nomeBarbearia) ?></strong>
                    <span>Agendamento online</span>
                </span>
            </a>

            <div class="nav-links">
                <a href="#servicos">Serviços</a>
                <a href="#funcionalidades">Funcionalidades</a>
                <a href="#agendamento">Agendar</a>
                <a href="#localizacao">Localização</a>
            </div>

            <div class="nav-actions">
                <a class="btn btn-outline" href="admin.php">Área do barbeiro</a>
                <a class="btn btn-primary" href="agendamento.php" target="_blank">Agendar agora</a>
                <button class="menu-toggle" type="button" aria-label="Abrir menu" onclick="toggleMenu()">☰</button>
            </div>
        </nav>

        <div class="mobile-menu" id="mobileMenu">
            <a href="#servicos" onclick="toggleMenu(false)">Serviços</a>
            <a href="#funcionalidades" onclick="toggleMenu(false)">Funcionalidades</a>
            <a href="#agendamento" onclick="toggleMenu(false)">Agendar agora</a>
            <a href="#localizacao" onclick="toggleMenu(false)">Localização</a>
            <a href="admin.php" onclick="toggleMenu(false)">Área do barbeiro</a>
        </div>
    </div>
</header>

<main id="inicio">
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow"><?= htmlspecialchars($marcaEmoji) ?> Atendimento com hora marcada • visual no capricho</span>
                <h1>Seu corte no horário, sem complicação.</h1>
                <p><?= htmlspecialchars($slogan) ?> Escolha o serviço, selecione um horário disponível e envie seu pedido de agendamento em poucos segundos.</p>

                <div class="hero-actions">
                    <a class="btn btn-primary" href="#agendamento">Agendar meu horário</a>
                    <a class="btn btn-outline" href="#servicos">Ver serviços</a>
                </div>

                <div class="trust-row" aria-label="Destaques">
                    <div class="trust-item">
                        <strong>Horários claros</strong>
                        <span>Agenda organizada por intervalos.</span>
                    </div>
                    <div class="trust-item">
                        <strong>Mobile-first</strong>
                        <span>Funciona bem no celular.</span>
                    </div>
                    <div class="trust-item">
                        <strong>Acesso restrito</strong>
                        <span>Painel separado para o barbeiro.</span>
                    </div>
                </div>
            </div>

            <div class="showcase" aria-label="Prévia da agenda">
                <div class="barber-card">
                    <div class="barber-hero-art">
                        <div class="barber-symbol"><?= htmlspecialchars($marcaEmoji) ?></div>
                    </div>

                    <div class="agenda-panel">
                        <div class="agenda-line">
                            <span class="dot"></span>
                            <span>
                                <strong>Próximo horário disponível</strong>
                                <small>Escolha corte, barba ou combo e confirme.</small>
                            </span>
                            <span class="status-pill">Online</span>
                        </div>
                        <div class="agenda-line">
                            <span class="dot"></span>
                            <span>
                                <strong>Cabelo + Barba</strong>
                                <small>Atendimento completo para renovar o visual.</small>
                            </span>
                            <span class="status-pill">Destaque</span>
                        </div>
                    </div>
                </div>

                <div class="floating-badge">
                    <strong>14 horários</strong>
                    <span>Opções distribuídas entre manhã e tarde para facilitar a escolha.</span>
                </div>
            </div>
        </div>
    </section>

    <section id="servicos">
        <div class="container">
            <div class="section-head">
                <span class="section-kicker">Serviços</span>
                <h2>Escolha o estilo e deixe o resto com a barbearia.</h2>
                <p>Uma vitrine direta para o cliente entender rapidamente o que pode agendar antes de chegar ao salão.</p>
            </div>

            <div class="services-strip">
                <?php foreach ($servicos as $servico): ?>
                    <span class="service-pill"><?= htmlspecialchars($servico) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="funcionalidades">
        <div class="container">
            <div class="section-head">
                <span class="section-kicker">Funcionalidades</span>
                <h2>Um Sistema para converter visitantes em agendamentos.</h2>
                <p>Visual profissional, navegação simples e foco total no caminho mais importante: o cliente escolher serviço, horário e confirmar contato.</p>
            </div>

            <div class="grid-4">
                <article class="feature-card">
                    <div class="icon"><?= htmlspecialchars($marcaEmoji) ?></div>
                    <h3>Agendamento rápido</h3>
                    <p>Formulário curto para escolher serviço, data, horário e enviar a solicitação sem dificuldade.</p>
                </article>
                <article class="feature-card">
                    <div class="icon"><?= htmlspecialchars($marcaEmoji) ?></div>
                    <h3>Experiência no celular</h3>
                    <p>Layout responsivo para o cliente acessar pelo WhatsApp, Instagram ou Google sem perder legibilidade.</p>
                </article>
                <article class="feature-card">
                    <div class="icon"><?= htmlspecialchars($marcaEmoji) ?></div>
                    <h3>Área do barbeiro</h3>
                    <p>Link preservado para acesso restrito ao painel administrativo da agenda.</p>
                </article>
                <article class="feature-card">
                    <div class="icon"><?= htmlspecialchars($marcaEmoji) ?></div>
                    <h3>Localização em destaque</h3>
                    <p>Endereço visível e CTA para facilitar a chegada do cliente até a barbearia.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="diferenciais">
        <div class="container grid-2">
            <div class="section-head">
                <span class="section-kicker">Diferenciais</span>
                <h2>Menos espera. Mais organização. Mais presença digital.</h2>
                <p>A página posiciona a barbearia como um atendimento moderno, com agenda clara e comunicação objetiva para o cliente.</p>
            </div>

            <div class="benefit-list">
                <div class="benefit-item">
                    <span class="check">✓</span>
                    <span><strong>Serviços bem apresentados</strong><span>O cliente vê os cortes e combos disponíveis antes de chamar ou agendar.</span></span>
                </div>
                <div class="benefit-item">
                    <span class="check">✓</span>
                    <span><strong>Horários organizados</strong><span>A grade reduz mensagens soltas e evita confusão na escolha do atendimento.</span></span>
                </div>
                <div class="benefit-item">
                    <span class="check">✓</span>
                    <span><strong>Visual profissional</strong><span>Hero, cards, CTA e seção de localização dão mais credibilidade à barbearia.</span></span>
                </div>
                <div class="benefit-item">
                    <span class="check">✓</span>
                    <span><strong>Pronto para evoluir</strong><span>A estrutura pode receber preço por serviço, confirmação automática, banco de dados e painel completo.</span></span>
                </div>
            </div>
        </div>
    </section>

    <section id="como-funciona">
        <div class="container">
            <div class="section-head">
                <span class="section-kicker">Como funciona</span>
                <h2>Da escolha do serviço à confirmação em poucos passos.</h2>
                <p>O fluxo foi pensado para ser direto e fácil, principalmente para quem chega pelo celular.</p>
            </div>

            <div class="grid-3">
                <article class="step-card">
                    <div class="number">1</div>
                    <h3>Escolha o serviço</h3>
                    <p>O cliente seleciona corte, barba, degradê, combo ou outro estilo disponível.</p>
                </article>
                <article class="step-card">
                    <div class="number">2</div>
                    <h3>Selecione data e horário</h3>
                    <p>A grade de horários orienta a escolha e deixa o pedido mais organizado.</p>
                </article>
                <article class="step-card">
                    <div class="number">3</div>
                    <h3>Confirme no site</h3>
                    <p>O sistema valida o horário e grava o agendamento diretamente no banco de dados.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="agendamento">
        <div class="container schedule-wrap">
            <div>
                <div class="section-head">
                    <span class="section-kicker">Agendamento</span>
                    <h2>Reserve seu horário agora.</h2>
                    <p>Preencha os dados abaixo. O horário será validado e gravado no banco de dados da barbearia.</p>
                </div>

                <div class="glass-card">
                    <h3>Horários disponíveis</h3>
                    <p>Manhã: 08:00 às 11:20. Tarde: 13:00 às 17:40. Os horários podem ser ajustados conforme a rotina da barbearia.</p>
                </div>

                <div class="glass-card agenda-publica">
                    <h3>Agenda de clientes</h3>
                    <p>Os horários já reservados aparecem como ocupados. Você só poderá desmarcar agendamentos feitos pelo mesmo dispositivo/conexão.</p>

                    <?php if (!$dbDisponivel): ?>
                        <p class="agenda-empty">Conecte o arquivo <strong>config.php</strong> para carregar e gravar a agenda no banco.</p>
                    <?php elseif (empty($agendaItens)): ?>
                        <p class="agenda-empty">Nenhum agendamento futuro cadastrado ainda.</p>
                    <?php else: ?>
                        <div class="agenda-list">
                            <?php foreach ($agendaItens as $item): ?>
                                <?php
                                    $meuAgendamento = (($item['ip_cliente'] ?? '') === $ipUsuario);
                                    $dataFormatada = date('d/m/Y', strtotime($item['data_agendamento']));
                                    $horaFormatada = substr((string) $item['horario_agendamento'], 0, 5);
                                ?>
                                <div class="agenda-public-item">
                                    <div>
                                        <strong><?= juju_h($dataFormatada) ?> às <?= juju_h($horaFormatada) ?></strong>
                                        <small>
                                            <?= $meuAgendamento ? 'Seu agendamento • ' . juju_h($item['servico'] ?? '') : 'Horário ocupado' ?>
                                        </small>
                                    </div>

                                    <?php if ($meuAgendamento): ?>
                                        <a class="btn-cancelar-agenda" href="?cancelar=<?= (int) $item['id'] ?>#agendamento" onclick="return confirm('Desmarcar seu horário?')">Desmarcar</a>
                                    <?php else: ?>
                                        <span class="agenda-badge">Ocupado</span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <form class="form-card" id="agendaForm" method="POST" action="#agendamento">
                <?php if ($alerta): ?>
                    <div class="alerta-agendamento <?= juju_h($alertaTipo) ?>">
                        <?= juju_h($alerta) ?>
                    </div>
                <?php endif; ?>

                <div class="form-grid">
                    <div class="field">
                        <label for="cliente">Seu nome</label>
                        <input type="text" id="cliente" name="cliente" placeholder="Digite seu nome" value="<?= juju_h($formValues['cliente']) ?>" required>
                    </div>

                    <div class="field">
                        <label for="telefone">Seu WhatsApp</label>
                        <input type="tel" id="telefone" name="telefone" placeholder="(75) 99973-1585" value="<?= juju_h($formValues['telefone']) ?>" required>
                    </div>

                    <div class="field full">
                        <label for="servico">Serviço desejado</label>
                        <select id="servico" name="servico" required>
                            <option value="">Selecione um serviço</option>
                            <?php foreach ($servicos as $servico): ?>
                                <option value="<?= juju_h($servico) ?>" <?= $formValues['servico'] === $servico ? 'selected' : '' ?>>
                                    <?= juju_h($servico) ?><?= isset($precos[$servico]) ? ' — R$ ' . number_format($precos[$servico], 2, ',', '.') : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field field-date">
                        <label for="data">Data</label>
                        <input type="date" id="data" name="data" value="<?= juju_h($formValues['data']) ?>" required>
                    </div>

                    <div class="field field-time">
                        <label>Horário</label>
                        <div class="times-grid" role="radiogroup" aria-label="Escolha o horário">
                            <?php foreach ($horarios as $i => $horario): ?>
                                <label class="time-option">
                                    <input type="radio" name="hora" value="<?= juju_h($horario) ?>" <?= $i === 0 ? 'required' : '' ?> <?= $formValues['horario'] === $horario ? 'checked' : '' ?>>
                                    <span><?= juju_h($horario) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="field full">
                        <p class="helper-text">Ao confirmar, o sistema valida se o horário ainda está livre e grava no banco de dados.</p>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit" name="agendar" value="1" <?= !$dbDisponivel ? 'disabled' : '' ?>>Confirmar agendamento</button>
                    <a class="btn btn-outline" href="admin.php">Acesso restrito</a>
                </div>
            </form>
        </div>
    </section>

    <section id="localizacao">
        <div class="container">
            <div class="location-card">
                <div class="location-content">
                    <span class="section-kicker">Localização</span>
                    <h2>Atendimento em <?= htmlspecialchars($localizacao) ?>.</h2>
                    <p>Agende antes de sair de casa e chegue com seu horário combinado. A barbearia fica em <?= htmlspecialchars($localizacao) ?>.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="#agendamento">Quero agendar</a>
                        <a class="btn btn-outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($localizacao) ?>">Abrir no mapa</a>
                    </div>
                </div>
                <div class="map-placeholder">
                    <div>
                        <strong>📍 <?= htmlspecialchars($localizacao) ?></strong>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.7376469148444!2d-39.654029025771024!3d-12.98862476015001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x73fdd001fd1da3f%3A0xcf86c671826f3254!2sMata%20das%20Covas!5e0!3m2!1spt-BR!2sbr!4v1779362623810!5m2!1spt-BR!2sbr" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="cta-final">
                <h2>Visual alinhado, agenda organizada e cliente chamando com mais facilidade.</h2>
                <p>Um Sistema moderno para a Barbearia do Juju destacar serviços e transformar visitas em pedidos de agendamento.</p>
                <div class="hero-actions" style="justify-content:center;">
                    <a class="btn btn-primary" href="agendamento.php" target="_blank">Agendar agora</a>
                    <a class="btn btn-outline" href="admin.php">Entrar no painel</a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer-inner">
        <span><?= htmlspecialchars($nomeBarbearia) ?> — Agendamento online.</span>
        <span>Desenvolvido por <a href="https://bacuridigital.com" target="_blank" rel="noopener">Bacuri Digital</a></span>
    </div>
</footer>

<script>
    function toggleMenu(force) {
        const menu = document.getElementById('mobileMenu');
        if (!menu) return;
        if (typeof force === 'boolean') {
            menu.classList.toggle('open', force);
            return;
        }
        menu.classList.toggle('open');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const dataInput = document.getElementById('data');
        if (!dataInput) return;

        const hoje = new Date();
        const ano = hoje.getFullYear();
        const mes = String(hoje.getMonth() + 1).padStart(2, '0');
        const dia = String(hoje.getDate()).padStart(2, '0');
        dataInput.min = `${ano}-${mes}-${dia}`;
    });
</script>
</body>
</html>
