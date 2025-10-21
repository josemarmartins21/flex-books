@if (session('alert_error'))
<script>
document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
                title: 'Erro',
                text: "{{ session('alert_error') }}",
                icon: 'error'
        });
});
</script>
@endif

@if (session('sucesso'))
       
{{--    <p onload="return alert('{{ session('sucesso') }}')"></p> --}}
   
@endif

@if (@session('success'))
<script>
        document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                        title: "Sucesso",
                        text: "{{ session('success') }}",
                        icon: "success",
                
                });
        })
</script>
@endif

@if ($errors->any())
        @php
        $mensagens = '';
                foreach ($errors->all() as $erro) {
                        $mensagens .= $erro . "<br>";

                }
        
        @endphp
        <script>
                document.addEventListener('DOMContentLoaded', () => {
                        Swal.fire({
                                title: "Erro",
                                html: "{!! $mensagens !!}",
                                icon: "error"
                        });
                });
        </script> 
@endif
