

function initKeyboardNavigation(){
    
    document.addEventListener('keydown', (event) => {

        if (event.target && ['INPUT','TEXTAREA','SELECT'].includes(event.target.tagName)) {
        return; }

        console.log("event  : "+event.key);
      
        switch (event.key) { 
            case '+':
              event.preventDefault(); 

                                                      
            break;          

            case '-':
              event.preventDefault(); 
                                                        
            break;                      

            case 'Home': ; case 'Backspace': 
              event.preventDefault(); 

                
                                                      
            break;

            case '':
              event.preventDefault(); 


            break;            

            case 'Insert':  
              event.preventDefault();

                                          
            break;            

            case 'Delete':  
                event.preventDefault();


            break;                              

            case 'End':  
                event.preventDefault(); 


            break;                  

            case 'Escape':
                event.preventDefault();

                
            break;

            case 'Tab':
                event.preventDefault();


            break;            

            case 'PageUp':          
                event.preventDefault();

            break;

            case 'PageDown':
                event.preventDefault();

            break;  
            
            case 'ArrowUp':
                event.preventDefault();
               
            break;

            case 'ArrowDown':      
                event.preventDefault();

              
            break;

            case 'ArrowRight':
              event.preventDefault();


            break;             

            case 'ArrowLeft':
              event.preventDefault();
               

            break;
            
            case 'Enter':                  
                event.preventDefault();
        
               
            break;//Enter      

            case 'F1':
              event.preventDefault();

                                          
            break;

            case 'F2':
              event.preventDefault(); 

            break;

            case 'F3':
              event.preventDefault();


            break;

            case 'F4':
                event.preventDefault();

            break;

            case 'F5':
                event.preventDefault();

                
            break;

            case 'F6':
                event.preventDefault();

                
            break;
            
            case 'F7':
                event.preventDefault();

                
            break;                            

            case 'F8':
                event.preventDefault();

                
            break;                                        
        
        }//switch                

    });//addEventListener()

    // Handle Mouse Pointer
    // Only rows with the green highlight use the pointer cursor on hover.
    document.addEventListener('mouseover', function(event) {
    var row = event.target.closest('tr');
    if (!row || !row.closest('tbody')) return;
    row.style.cursor = row.classList.contains('bg-success') ? 'pointer' : 'default';
    });

    document.addEventListener('mouseout', function(event) {
    var row = event.target.closest('tr');
    if (!row || !row.closest('tbody')) return;
    row.style.cursor = 'default';
    });

} //initKeyboardNigation()


document.getElementById('btnradio1').addEventListener('click', function() {
    // Code to create tables
    console.log('Create Tables button clicked');


    
});

document.getElementById('btnradio2').addEventListener('click', function() {
    console.log('Empty Tables button clicked');

    Swal.fire({
        title: 'Vider les tables ?',
        text: 'Les tables tickets , lignes_ticket et etat_z seront vidées et leurs compteurs remis à 1.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Vider les tables',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#dc3545'
    }).then(async function(result) {
        if (!result.isConfirmed) {
            return;
        }

        Swal.fire({
            title: 'Vidage des tables...',
            allowOutsideClick: false,
            didOpen: function() {
                Swal.showLoading();
            }
        });

        try {
            const response = await fetch('emptyTables.php', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.error || 'Impossible de vider les tables.');
            }

            await Swal.fire({
                title: 'Tables vidées',
                text: data.message,
                icon: 'success'
            });
        } catch (error) {
            await Swal.fire({
                title: 'Erreur',
                text: error.message || 'Impossible de vider les tables.',
                icon: 'error'
            });
        }
    });
});   

document.getElementById('btnradio3').addEventListener('click', function() {
    // Code to read tables
    console.log('Read Tables button clicked');
});

document.getElementById('btnradio4').addEventListener('click', function() {
    // Code to print tables
    console.log('Print   Tables button clicked');
});

//====================================================================================

document.getElementById('btnradio5').addEventListener('click', async function() {
    const confirmed = await Swal.fire({
        title: 'Initialiser les tickets ?',
        text: 'Un ticket vide sera créé pour chaque utilisateur',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Initialiser',
        cancelButtonText: 'Annuler'
    });

    if (!confirmed.isConfirmed) {
        return;
    }

    Swal.fire({
        title: 'Initialisation des tickets...',
        allowOutsideClick: false,
        didOpen: function() {
            Swal.showLoading();
        }
    });

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
            throw new Error('Jeton de sécurité absent. Rechargez la page puis réessayez.');
        }

        const response = await fetch('initTickets.php', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'X-CSRF-Token': csrfToken.content
            }
        });
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Impossible d’initialiser les tickets.');
        }

        await Swal.fire({
            title: 'Tickets initialisés',
            text: data.message,
            icon: 'success'
        });
    } catch (error) {
        await Swal.fire({
            title: 'Erreur',
            text: error.message || 'Impossible d’initialiser les tickets.',
            icon: 'error'
        });
    }
});

//==================================================================================

document.getElementById('btnradio6').addEventListener('click', async function() {
    const confirmed = await Swal.fire({
        title: 'RAZ  Z ?',
        text: 'Tous les Z seront remis à zero !',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'RAZ',
        cancelButtonText: 'Annuler'
    });

    if (!confirmed.isConfirmed) {
        return;
    }

    Swal.fire({
        title: 'RAZ des Z...',
        allowOutsideClick: false,
        didOpen: function() {
            Swal.showLoading();
        }
    });

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
            throw new Error('Jeton de sécurité absent. Rechargez la page puis réessayez.');
        }

        const response = await fetch('raz_z.php', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'X-CSRF-Token': csrfToken.content
            }
        });
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Impossible de remettre à zero les Z.');
        }

        await Swal.fire({
            title: 'Z sont remis à Zero !',
            text: data.message,
            icon: 'success'
        });
    } catch (error) {
        await Swal.fire({
            title: 'Erreur',
            text: error.message || 'Impossible de remettre à zero les Z.',
            icon: 'error'
        });
    }
});