
    {{-- JAVASCRIPT --}}
    <script>
        $(document).ready(function() {
            // $('#datatable').DataTable();
            var table = $('#t_users').DataTable();

        });

        // --- BOTÕES DE EDITAR ---
        document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btn-edit-user');
            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const userId = this.getAttribute('data-id');
                    const userName = this.getAttribute('data-name');
                    const userEmail = this.getAttribute('data-email');

                    // Preencher os campos do modal com os dados do usuário
                    document.getElementById('edit-name').value = userName;
                    document.getElementById('edit-email').value = userEmail;

                    //Preencher os campos de password com vazio para evitar mostrar a senha atual
                    document.getElementById('edit-password').value = '';
                    document.getElementById('edit-password-confirm').value = '';

                    // Atualizar o action do formulário
                    // Construir rota correta
                    let route = document.getElementById('route-update-user').value;
                    route = route.replace(':id', userId);
                    // Atualizar action do formulário
                    document.getElementById('formEditarUsuario').action = route;
                    // document.getElementById('formEditarUsuario').action = "/users/" + userId;
                }); //Fim de botao click
            }); // Fim botao editButtons



             // --- ENVIO DO FORMULÁRIO VIA AJAX ---

             const form = document.getElementById('formEditarUsuario');
             form.addEventListener('submit', function (e){
                e.preventDefault();

                    const action = form.action;
                    const formData = new FormData(form);

                      // IMPORTANTE: informar ao Laravel que é PUT
                    formData.append('_method', 'PUT');
                    fetch( action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest'
                            },
                    })
                    .then(data => {
                        if(data.success){
                            const modal = bootstrap.Modal.getInstance(document.getElementById('editarUsuarioModal'));
                            modal.hide();
                            location.reaload();
                        }
                    })
                        .catch(error => {
                            mostrarErros(error.errors);
                        })

                    );

                    // --- FUNÇÃO PARA MOSTRAR ERROS NO MODAL ---
                    function mostrarErros(errors) {
                            const errorBox = document.getElementById('edit-errors');
                            errorBox.InnerHTML = '';
                            for ( let campo in errors){

                                errors[campo].forEach(msg => {
                                        errorBox.InnerHTML += '<div class="alert  alert-danger p-1 mb-1"> ${msg} </div>'
                                    });
                            }
                            const modal = new bootstrap.Modal(document.getElementById('editarUsuarioModal'));
                            modal.show()

                        }
                    }

             });// Fim de Lister Formulario de editUsuario
        });
    </script>
