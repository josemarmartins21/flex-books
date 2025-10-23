window.confirmDelete = function (id) {
    Swal.fire({
    title: "Tem certeza que realmente pretende excluir o livro?",
    text: "Essa ação não pode ser desfeita!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#014034",
    cancelButtonColor: "#da2626",
    confirmButtonText: "Sim",
    cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit()
        }
    });   
}

window.confirmAuth = function() {
    Swal.fire({
    title: "Autorizaçãp",
    text: "O envio deste livro foi autorizado pelo autor?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#014034",
    cancelButtonColor: "#da2626",
    confirmButtonText: "Sim",
    cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('upload-form').submit()
        }
    }); 
}