<div class="footer">
    <div class="copyright">
        <p>Copyright © Todos directos reservados
        </p>
    </div>
</div>

<!-- container-scroller -->
@if (session('create'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Cadastrado com sucesso!',
            showConfirmButton: true
        })
    </script>
@elseif(session('destroy'))
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Eliminado com sucesso!',
            showConfirmButton: true
        })
    </script>
@elseif(session('encontrado'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Já envio candidatura para esta vaga!',
            showConfirmButton: true
        })
    </script>
@elseif(session('update'))
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Atulização realizada com sucesso!',
            showConfirmButton: true
        })
    </script>
@elseif(session('edit'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Alterações foram salvas com sucesso!',
            showConfirmButton: true
        })
    </script>
@elseif(session('create_image'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Imagens foram salvas com sucesso!',
            showConfirmButton: true
        })
    </script>
@elseif(session('NoAuth'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Não tem autorização para visualizar esta página!',
            showConfirmButton: false,
            timer: 2500
        })
    </script>
@elseif(session('curriculoError'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Curriculo não encontrado!',
            showConfirmButton: false,
            timer: 2500
        })
    </script>
@endif


@if (isset($perfil) && $perfil <= 0)
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Termine de Preencher o seu Perfil para candidatar-se a uma vaga!',
            showConfirmButton: true
        })
    </script>
@endif
@if (isset($empresas) && $empresas <= 0)
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Termine de Preencher os dados da sua empresa para poder publicar uma vaga!',
            showConfirmButton: true
        })
    </script>
@endif

<script>
    $(document).ready(function() {

        $('#deleteCategoryBtn').click(function(e) {
            e.preventDefault();
            var category_id = $(this).val();
            console.log(category_id);
            $('#category_id').val(category_id);
            $('#deleteModal').modal('show');

        });
    });
</script>

<script src="/dashboard/public/vendor/global/global.min.js" type="text/javascript"></script>
<script src="/dashboard/public/vendor/bootstrap-datetimepicker/js/moment.js" type="text/javascript"></script>
<script src="/dashboard/public/vendor/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"
type="text/javascript"></script>
<script src="/dashboard/public/vendor/bootstrap-select/dist/js/bootstrap-select.min.js" type="text/javascript"></script>
<script src="/dashboard/public/vendor/jquery-smartwizard/dist/js/jquery.smartWizard.js" type="text/javascript"></script>
<script src="/dashboard/public/vendor/jquery-validation/jquery.validate.min.js" type="text/javascript"></script>
<script src="/dashboard/public/js/plugins-init/jquery.validate-init.js" type="text/javascript"></script>
<script src="/dashboard/public/js/custom.min.js" type="text/javascript"></script>
<script src="/dashboard/public/js/deznav-init.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/global/global.min.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/bootstrap-datetimepicker/js/moment.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"
type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"
type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/jquery-smartwizard/dist/js/jquery.smartWizard.js"
type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/jquery-validation/jquery.validate.min.js" type="text/javascript">
</script>
<script src="/dashboard//dashboard/public/js/plugins-init/jquery.validate-init.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/js/custom.min.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/js/deznav-init.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/global/global.min.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/bootstrap-datetimepicker/js/moment.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"
type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"
type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/chart.js/Chart.bundle.min.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/owl-carousel/owl.carousel.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/peity/jquery.peity.min.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/js/dashboard/dashboard-1.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/js/custom.min.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/js/deznav-init.js" type="text/javascript"></script>
<!--		<script src="https://jobie.dexignzone.com/laravel/demo/js/custom.min.js" type="text/javascript"></script>
                    <script src="https://jobie.dexignzone.com/laravel/demo/js/deznav-init.js" type="text/javascript"></script> -->

<script src="/dashboard//dashboard/public/vendor/global/global.min.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/bootstrap-datetimepicker/js/moment.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"
type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"
type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/jquery-smartwizard/dist/js/jquery.smartWizard.js"
type="text/javascript"></script>
<script src="/dashboard//dashboard/public/vendor/jquery-validation/jquery.validate.min.js" type="text/javascript">
</script>
<script src="/dashboard//dashboard/public/js/plugins-init/jquery.validate-init.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/js/custom.min.js" type="text/javascript"></script>
<script src="/dashboard//dashboard/public/js/deznav-init.js" type="text/javascript"></script>
<!--		<script src="https://jobie.dexignzone.com/laravel/demo/js/custom.min.js" type="text/javascript"></script>
                                   <script src="https://jobie.dexignzone.com/laravel/demo/js/deznav-init.js" type="text/javascript"></script> -->
<script>
    // Replace the <textarea id="editor1"> with a CKEditor 4
    // instance, using default configuration.
    CKEDITOR.replace('editor1');
</script>

</body>

<!-- Mirrored from jobie.dexignzone.com/laravel/demo/index by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 14 Feb 2022 14:18:58 GMT -->

</html>
