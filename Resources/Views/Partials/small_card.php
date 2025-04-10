<?php
/**
 * Renderiza el componente card
 * @param array $config Configuración de la card:
 *   - title (string) [requerido]: Título de la card
 *   - value (string|int): Valor principal (puede ser porcentaje o número)
 *   - show_progress (bool): Si muestra la barra de progreso (default: false)
 *   - progress_value (int): Porcentaje de progreso (0-100)
 *   - color (string): Color Bootstrap (primary, info, success, etc.)
 *   - icon (string): Clase de FontAwesome (ej: 'fa-calendar')
 */
function small_card(array $config)
{
    // Validación básica
    if (empty($config['title'])) {
        throw new InvalidArgumentException('El título es requerido');
    }

    // Valores por defecto
    $defaults = [
        'value' => '',
        'show_progress' => false,
        'progress_value' => 0,
        'color' => 'primary',
        'icon' => 'fa-calendar'
    ];

    $config = array_merge($defaults, $config);
    extract($config);
    ?>
    <div class="col-xl-3 col-md-6 mb-4">
        <div id="<?= $id_color ?>" class="card border-left-<?= $color ?> shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                            <?= $title ?>
                        </div>

                        <?php if ($show_progress): ?>
                            <!-- Versión con barra de progreso -->
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div id="<?= $id_value ?>" class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?= $value ?>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        <div id="<?= $id_progress ?>" class=" progress-bar bg-<?= $color ?>" role="progressbar"
                                            style="width: <?= $progress_value ?>%" aria-valuenow="<?= $progress_value ?>"
                                            aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- Versión simple -->
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $value ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-auto">
                        <i class="fas <?= $icon ?> fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}