<?php
/**
 * Renderiza el componente page heading
 * @param array $config Configuracion del heading
 *   - title (string) [requerido]: Main title
 *   - show_button (bool): if you want to show a button on the right
 *   - button_text (string): button text
 *   - button_onclick (string): funcion on click button
 *   - button_color (string): Button color bootstrap
 *   - button_icon (string): Button icon class for font awesome example 'fa-download'
 */
function page_heading(array $config)
{
    // Valores por defecto si es que no se escribe uno
    $defaults = [
        'show_button' => false,
        'button_color' => 'primary',
        'button_icon' => '',
        'button_onclick' => ''
    ];

    // el merge para fucionar los arreglos sobre escribe los valores por defecto
    $config = array_merge($defaults, $config);

    
    // aqui puedo implementar algo de los logs. . .
    if (empty($config['title'])) {
        throw new InvalidArgumentException('El título es requerido en page_heading');
    }
    if ($config['show_button'] && empty($config['button_text'])) {
        throw new InvalidArgumentException('button_text es requerido cuando show_button=true');
    }

    extract($config);
    ?>
    <div class="page-heading d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= htmlspecialchars($title) ?></h1>
        <?php if ($show_button) { ?>
            <button onClick="<?= $button_onclick ?>"
                class="d-none d-sm-inline-block btn btn-sm btn-<?= $button_color ?> shadow-sm">
                <i class="fas <?= $button_icon ?> fa-sm text-white-50"></i>
                <?= htmlspecialchars($button_text) ?>
            </button>
        <?php } ?>
    </div>
<?php } ?>