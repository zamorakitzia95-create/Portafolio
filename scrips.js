document.addEventListener('DOMContentLoaded', ()=>{
    const hamburgesa = document.getElementById('btn-hambur');
    const navmenu = document.querySelector('.navmenu');
    const navLinks = document.querySelectorAll ('.navmenu a');
    if (!hamburgesa || !navmenu) return;

    // 1. ABRIR Y CERRAR EL MENU  AL HACER CLIC EN EL BOTON
    hamburgesa.addEventListener('click', () =>{
        hamburgesa.classList.toggle('active');
        navmenu.classList.toggle('active');
        
    });
    // 2. cerrar el menu cuando el usuario hace clik
    navLinks.forEach(link => {
        link.addEventListener('click', () =>{
            hamburgesa.classList.remove('active');
            navmenu.classList.remove('active');

        });
    });
    // 3. cerrar el menu 
    document.addEventListener('click', (e)=>{
    if (!hamburgesa.contains(e.target) && !navmenu.contains(e.target)) { 
            hamburgesa.classList.remove('active');
            navmenu.classList.remove('active');
    }

    })

});
