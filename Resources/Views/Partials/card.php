<?php
/**
 * Renderiza un panel card
 * @param array $config Configuración:
 *   - header: string (requerido) - Título del panel
 *   - body: string|callable - Contenido principal
 *   - dropdown: bool - Mostrar menú dropdown (default: false)
 *   - dropdown_header: string - Título del dropdown
 *   - dropdown_items: array - Items del dropdown [['onclick'=>'...', 'name'=>'...']]
 */
function card(array $config)
{
    $defaults = [
        'dropdown' => false,
        'dropdown_header' => 'Opciones',
        'dropdown_items' => [],
        'body' => ''
    ];

    extract(array_merge($defaults, $config));

    if (empty($header)) {
        throw new InvalidArgumentException('El header es requerido');
    }
    ?>
    <div class="card shadow mb-4 w-100 h-100">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">
                <?= $header ?>
            </h6>

            <?php if ($dropdown) { ?>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                        <div class="dropdown-header"><?= $dropdown_header ?></div>
                        <?php foreach ($dropdown_items as $item) { ?>
                            <button class="dropdown-item" onClick="<?= $item['onclick'] ?>">
                                <?= $item['name'] ?>
                            </button>
                        <?php }?>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="card-body ">
            <?php if (is_callable($body)) { ?>
                <?php call_user_func($body); ?>
            <?php } else { ?>
                <?= $body ?>
            <?php } ?>
        </div>
    </div>
    <?php
}