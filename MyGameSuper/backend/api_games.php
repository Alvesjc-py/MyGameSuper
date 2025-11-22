<?php
/**
 * api_games.php - Retorna lista de jogos (tier list) em JSON.
 * Método: GET
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // opcional para teste local

require_once __DIR__ . '/conexao.php';
$pdo = getPDO();

try {
    // Seleciona coluna img (adaptada ao banco existente) e expõe como 'imagem' para o frontend em ordem ASC
    $stmt = $pdo->query("SELECT id, titulo, descricao, IFNULL(img,'') AS imagem FROM tierlist ORDER BY id ASC");
    $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Resolver extensão real do arquivo em assets/upload
    $uploadDir = realpath(__DIR__ . '/../assets/upload');
    $exts = ['png','jpg','jpeg','webp','gif'];
    // Mapeamento manual para títulos -> nome de arquivo base (sem extensão)
    $map = [
        'Super Mario World' => 'SuperMarioWorld',
        'The Legend of Zelda: A Link to the Past' => 'TheLegendofZelda',
        'Donkey Kong Country' => 'DonkeyKongCountry',
        'Super Metroid' => 'SuperMetroid',
        'Chrono Trigger' => 'ChronoTrigger',
        'Street Fighter II' => 'StreetFighterII',
        'Final Fantasy VI' => 'FinalFantasyVI',
        'Mega Man X' => 'MegaManX',
        "Yoshi's Island" => 'YoshisIsland',
        'Kirby Super Star' => 'KirbySuperStar',
        'EarthBound' => 'EarthBound',
        'Super Mario Kart' => 'SuperMarioKart'
    ];

    foreach ($dados as &$row) {
        $nomeBase = $row['imagem'];
        $titulo    = $row['titulo'];

        // 1. Se há nomeBase sem extensão, tenta anexar extensão
        if ($nomeBase && strpos($nomeBase, '.') === false) {
            foreach ($exts as $ext) {
                $tentativa = $nomeBase . '.' . $ext;
                if ($uploadDir && file_exists($uploadDir . DIRECTORY_SEPARATOR . $tentativa)) {
                    $row['imagem'] = $tentativa; break; }
            }
        }
        // 2. Se há nomeBase com extensão mas arquivo não existe, tenta variações de mesma base
        if ($row['imagem'] && strpos($row['imagem'], '.') !== false && $uploadDir && !file_exists($uploadDir . DIRECTORY_SEPARATOR . $row['imagem'])) {
            $base = pathinfo($row['imagem'], PATHINFO_FILENAME);
            foreach ($exts as $ext) {
                $tentativa = $base . '.' . $ext;
                if (file_exists($uploadDir . DIRECTORY_SEPARATOR . $tentativa)) { $row['imagem'] = $tentativa; break; }
            }
        }
        // 3. Se ainda vazio/inválido, usa mapeamento manual
        if ((!$row['imagem'] || ($uploadDir && !file_exists($uploadDir . DIRECTORY_SEPARATOR . $row['imagem']))) && isset($map[$titulo])) {
            $baseMap = $map[$titulo];
            foreach ($exts as $ext) {
                $tentativa = $baseMap . '.' . $ext;
                if ($uploadDir && file_exists($uploadDir . DIRECTORY_SEPARATOR . $tentativa)) { $row['imagem'] = $tentativa; break; }
            }
        }
        // 4. Último fallback: gerar slug do título
        if (!$row['imagem'] || ($uploadDir && !file_exists($uploadDir . DIRECTORY_SEPARATOR . $row['imagem']))) {
            $slug = preg_replace('/[^A-Za-z0-9]/', '', $titulo);
            foreach ($exts as $ext) {
                $tentativa = $slug . '.' . $ext;
                if ($uploadDir && file_exists($uploadDir . DIRECTORY_SEPARATOR . $tentativa)) { $row['imagem'] = $tentativa; break; }
            }
        }
        // 5. Se ainda não encontrou nada, mantém vazio para placeholder no frontend
        if (!$row['imagem'] || ($uploadDir && !file_exists($uploadDir . DIRECTORY_SEPARATOR . $row['imagem']))) {
            $row['imagem'] = '';
        }
        // 6. Tentativa adicional: normalização de nomes (remove caracteres não alfanuméricos) para casar com arquivos como "Yoshi'sIsland"
        if ($uploadDir && (!$row['imagem'] || !file_exists($uploadDir . DIRECTORY_SEPARATOR . $row['imagem']))) {
            static $normFiles = null;
            if ($normFiles === null) {
                $normFiles = [];
                foreach (scandir($uploadDir) as $f) {
                    if ($f[0] === '.') continue;
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (!in_array($ext, $exts)) continue;
                    $base = pathinfo($f, PATHINFO_FILENAME);
                    $norm = preg_replace('/[^A-Za-z0-9]/', '', $base);
                    $normFiles[$norm] = $f; // sobrescreve se repetir, suficiente para este caso
                }
            }
            $normTitle = preg_replace('/[^A-Za-z0-9]/', '', $titulo);
            if (isset($normFiles[$normTitle])) {
                $row['imagem'] = $normFiles[$normTitle];
            }
        }
        // 7. Se ainda não existir, garante vazio para placeholder no frontend
        if ($uploadDir && $row['imagem'] && !file_exists($uploadDir . DIRECTORY_SEPARATOR . $row['imagem'])) {
            $row['imagem'] = '';
        }
    }
    unset($row);

    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['erro' => 'Falha ao consultar jogos', 'detalhe' => $e->getMessage()]);
}
