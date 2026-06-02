<?php
require_once '../config/conexao.php';

$busca     = isset($_GET['busca'])     ? trim($_GET['busca'])     : '';
$categoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';

$cats = $conn->query("SELECT DISTINCT categoria FROM pratos ORDER BY categoria");

$where  = [];
$params = [];
$types  = '';

if ($busca !== '') {
    $where[]  = "(nome LIKE ? OR descricao LIKE ?)";
    $termo    = "%" . $busca . "%";
    $params[] = $termo;
    $params[] = $termo;
    $types   .= 'ss';
}

if ($categoria !== '') {
    $where[]  = "categoria = ?";
    $params[] = $categoria;
    $types   .= 's';
}

$sql = "SELECT id, nome, descricao, categoria, preco, disponivel FROM pratos";
if ($where) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY categoria, nome";

if ($params) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = $conn->query($sql);
}
?>
<?php require_once '../includes/header.php'; ?>

<form method="GET" action="" class="filtros">
    <input type="text" name="busca" value="<?= htmlspecialchars($busca) ?>" placeholder="Buscar prato ou descrição...">
    <select name="categoria">
        <option value="">Todas as categorias</option>
        <?php while ($cat = $cats->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($cat['categoria']) ?>" <?= $categoria === $cat['categoria'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['categoria']) ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Filtrar</button>
    <?php if ($busca !== '' || $categoria !== ''): ?>
        <a href="cardapio.php">Limpar</a>
    <?php endif; ?>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th><th>Nome</th><th>Descrição</th><th>Categoria</th><th>Preço</th><th>Disponível</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($prato = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $prato['id'] ?></td>
                <td><strong><?= htmlspecialchars($prato['nome']) ?></strong></td>
                <td style="color:#777;"><?= htmlspecialchars($prato['descricao']) ?></td>
                <td><span class="categoria-tag"><?= htmlspecialchars($prato['categoria']) ?></span></td>
                <td class="preco">R$ <?= number_format($prato['preco'], 2, ',', '.') ?></td>
                <td>
                    <?php if ($prato['disponivel']): ?>
                        <span class="badge badge-sim">✔ Sim</span>
                    <?php else: ?>
                        <span class="badge badge-nao">✘ Não</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" class="sem-dados">Nenhum prato encontrado.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php if ($resultado): ?>
    <p class="total">Total de pratos: <strong><?= $resultado->num_rows ?></strong></p>
<?php endif; ?>

<?php $conn->close(); require_once '../includes/footer.php'; ?>
