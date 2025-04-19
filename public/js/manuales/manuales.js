//BASE_PATH NECESITA SER INICIALIZADO ANTES
var currentManual = 'usuario';    
function toggleManual() {
    const viewer = document.getElementById('manualViewer');
    const button = document.querySelector('.page-heading button');
    
    if(currentManual === 'usuario') {
        viewer.src = `${BASE_PATH}/documentos/Manual_Tecnico.pdf`;
        button.innerHTML = '<i class="fas fa-exchange-alt fa-sm text-white-50"></i> Cambiar a Manual de Usuario';
        currentManual = 'tecnico';
    } else {
        viewer.src = `${BASE_PATH}/documentos/Manual_Usuario.pdf`;
        button.innerHTML = '<i class="fas fa-exchange-alt fa-sm text-white-50"></i> Cambiar a Manual Técnico';
        currentManual = 'usuario';
    }
}