<?php
require_once("function.php");
index();
include HEADER_TEMPLATE;
?>

<header>
    <div class="row">
        <div class="col-sm-6">
            <h1>Clientes</h1>

            <form action="index.php" method="post" class="search-bar d-flex align-items-center gap-2">
                <input
                    type="text"
                    name="customers"
                    maxlength="80"
                    value="<?php echo e($_POST['customers'] ?? ''); ?>"
                    placeholder="Pesquisar cliente pelo nome..."
                    class="form-control">

                <button type="submit" class="btn btn-crud-primary">
                    <i class="fas fa-search"></i><span>Pesquisar</span>
                </button>

                <a href="index.php" class="btn btn-crud-secondary">
                    Limpar
                </a>
            </form>
        </div>

        <div class="col-sm-6 d-flex justify-content-end align-items-end gap-2">
            <?php if (is_logged()): ?>
            <a class="btn btn-crud-primary" href="add.php">
                <i class="fa-solid fa-user-plus"></i> Novo Cliente
            </a>
            <?php endif; ?>

            <a class="btn btn-crud-secondary" href="index.php">
                <i class="fa-solid fa-refresh"></i> Atualizar
            </a>
        </div>
    </div>
</header>
<?php if (!empty($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo e($_SESSION['type'] ?? 'info'); ?> alert-dismissible" role="alert">
        <?php echo e($_SESSION['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php clear_messages(); // limpa $_SESSION['message'] e $_SESSION['type'] 
    ?>
<?php endif; ?>

<hr>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th width="30%">Nome</th>
                <th>CEP</th>
                <th>Telefone</th>
                <th>Atualizado em</th>
                <th>Foto</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($customers): ?>
                <?php foreach ($customers as $c): ?>
                    <tr>
                        <td><?php echo (int) $c['id']; ?></td>
                        <td><?php echo e($c['nome']); ?></td>
                        <td><?php echo e(cep($c['cep'])); ?></td>
                        <td><?php echo e(telefone($c['phone'])); ?></td>
                        <td><?php echo e(formatData($c['modified'], "d/m/Y - H:i:s")); ?></td>
                        <td>
                            <?php if (!empty($c['foto'])): ?>
                                <img
                                    src="<?php echo e(IMG_URL . $c['foto']); ?>"
                                    class="user-photo shadow"
                                    alt="Foto de <?php echo e($c['nome']); ?>">
                            <?php else: ?>
                                <div class="user-photo shadow d-flex align-items-center justify-content-center bg-light text-muted"
                                    title="Sem foto">
                                    <i class="fa-regular fa-user"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="actions text-end">
                            <a href="view.php?id=<?php echo (int) $c['id']; ?>" class="btn btn-sm btn-crud-view"><i
                                    class="fa fa-eye"></i> Visualizar</a>
                            <?php if (is_logged()): ?>
                            <a href="edit.php?id=<?php echo (int) $c['id']; ?>" class="btn btn-sm btn-crud-edit"><i
                                    class="fa fa-pencil"></i> Editar</a>
                            <a href="#" class="btn btn-sm btn-crud-delete" data-bs-toggle="modal" data-bs-target="#delete-modal"
                                data-id="<?php echo (int) $c['id']; ?>">
                                <i class="fa fa-trash"></i> Excluir
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Nenhum registro encontrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$modal_titulo = 'Excluir Cliente';
$modal_texto  = 'Deseja realmente excluir este cliente?';
if (is_logged()) { include "modal.php"; }
?>
<?php include FOOTER_TEMPLATE; ?>