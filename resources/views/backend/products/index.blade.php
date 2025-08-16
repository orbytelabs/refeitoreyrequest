@extends('layouts.layout')
@push('css')
@endpush
@section('title')
Produtos
@endsection
@section('content')
  <!-- Column -->
<div class="main-content">
  <div class="section__content section__content--p30">
    <div class="container-fluid">
      <div class="col-lg-12">
        <div class="card" >
          <div class="card-header">
            <div class="overview-wrap">
                <h5 class="title-5">Produtos</h5>
                <a href="javascript:void(0)" onclick="openModalCreateType()" class="au-btn au-btn-icon au-btn--blue">
                    <i class="zmdi zmdi-plus"></i>Cadastrar
                </a>
            </div>
          </div>
            <div class="card-body">
              <div class="card-title">
                  <h3 class="text-center title-2">Produtos</h3>
              </div>
              <hr>
              <div class="table-responsive">
                  <table id="list-types" class="table">
                      <thead class="thead-dark text-center">
                          <tr>
                            <th scope="col" class="text-center">ID</th>
                            <th scope="col" class="text-center">Imagem</th>
                            <th scope="col" class="text-center">Nome</th>
                            <th scope="col" class="text-center">Preço</th>
                            <th scope="col" class="text-center">Status</th>
                            <th scope="col" class="text-center">Ações</th>
                          </tr>
                      </thead>
                      <tbody class="text-center">
                      </tbody>
                  </table>
              </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Modal cadastrar produtos -->
<div id="modal-create-types" class="modal fade" tabindex="-1"
    aria-labelledby="info-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title" id="info-header-modalLabel">Cadastrar Produto
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
                <div class="modal-body">
                 <form id="form-modal-create-types" enctype="multipart/form-data" novalidate="novalidate">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 offset-md-3 mr-auto ml-auto">
                            <div class="card-body text-secondary">
                                <label for="x_card_code" class="control-label mb-1">Imagem</label>
                                <div class="mt-2 text-center">
                                    <img id="previewImageCreate" src="{{ asset('images/default-product.jpg') }}" alt="Prévia" class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                                </div>
                                <div class="input-group mt-2">
                                    <input id="product_image" name="product_image" type="file" class="form-control cc-cvc">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 offset-md-3 mr-auto ml-auto">
                            <div class="card-body text-secondary">
                                <label for="x_card_code" class="control-label mb-1">Nome</label>
                                <div class="input-group">
                                    <input id="product_name" name="product_name" type="text" class="form-control cc-cvc">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 offset-md-3 mr-auto ml-auto">
                            <div class="card-body text-secondary">
                                <label for="x_card_code" class="control-label mb-1">Preço</label>
                                <div class="input-group">
                                    <input id="product_price" name="product_price" type="text" class="form-control cc-cvc money">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <div class="modal-footer">
                        <button id="payment-button" type="button" onclick="createType()" class="btn btn-lg btn-info btn-block">
                            <i class="fa fa-plus-square"></i>&nbsp;
                            <span id="payment-button-amount">Cadastrar</span>
                            <span id="payment-button-sending" style="display:none;">Sending…</span>
                        </button>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal editar produtos -->
<div id="modal-edit-types" class="modal fade" tabindex="-1"
    aria-labelledby="info-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title" id="info-header-modalLabel">Editar Produto
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-modal-edit-types" novalidate="novalidate">
              @csrf
                <div class="modal-body">
                <input type="hidden" id="modal-edit-products-id_product">
                    <div class="row">
                        <div class="col-md-12 offset-md-3 mr-auto ml-auto">
                            <div class="card-body text-secondary">
                                <label for="x_card_code" class="control-label mb-1">Imagem</label>
                                <div class="mt-2 text-center">
                                    <img id="previewImageEdit" src="{{ asset('images/default-product.jpg') }}" alt="Prévia" class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                                </div>
                                <div class="input-group mt-2">
                                    <input id="model-product_image" name="product_image" type="file" class="form-control cc-cvc">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 offset-md-3 mr-auto ml-auto">
                            <div class="card-body text-secondary">
                                <label for="x_card_code" class="control-label mb-1">Nome</label>
                                <div class="input-group">
                                    <input id="model-product_name" name="product_name" type="text" class="form-control cc-cvc">
                                </div>
                            </div>
                        </div>
                         <div class="col-md-12 offset-md-3 mr-auto ml-auto">
                            <div class="card-body text-secondary">
                                <label for="x_card_code" class="control-label mb-1">Preço</label>
                                <div class="input-group">
                                    <input id="model-product_price" name="product_price" type="text" class="form-control cc-cvc money">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <div class="modal-footer">
                <button id="payment-button" type="button" onclick="updateTypes()" class="btn btn-lg btn-info btn-block">
                    <i class="fa fa-wrench"></i>&nbsp;
                    <span id="payment-button-amount">Editar</span>
                    <span id="payment-button-sending" style="display:none;">enviando…</span>
                </button>
            </div>
        </div>
        </form>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<!-- Modal deletar funcionario -->
<div id="modal-delete-type" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
          @csrf
            <input type="hidden" id="modal-delete-type-id">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel" style="color:white;">Deletar Produto
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado </h5>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="deleteType()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
@endsection
@push('scripts')
    <script>
        $(function(){
            listTypes();
        });

        function listTypes(){
          $('#list-types').DataTable( {
              processing: true,
              //serverSide: true,
            //   autoWidth: true,
              "dom": '<"pull-right"f><"pull-left"l>tip',
              "language": {
                    "lengthMenu": "Exibindo _MENU_ registros por página",
                    "zeroRecords": "Nenhum registro",
                    "info": "Exibindo a página _PAGE_ de _PAGES_",
                    "infoEmpty": "Nenhum registro",
                    "infoFiltered": "(Exibindo _MAX_ resultados)",
                    "sSearch":       	"Pesquisar",
                    "oPaginate": {
                        "sFirst":    	"Primeira",
                        "sPrevious": 	"<",
                        "sNext":     	">",
                        "sLast":     	"Ultima"
                    },
              },
              ajax: {
                url: "{{route('types.list')}}",
                dataSrc: 'data'
              },
              columns: [
                    { data: 'id'},
                    { data: 'product_image', render: function(data) {
                        if (data) {
                            return `<img class="rounded-circle" src="{{ asset('${data}') }}" style="width: 30px; height: 30px; object-fit: cover;">`;
                        }
                        return `<img class="rounded-circle" src="{{ asset('images/default-product.jpg') }}" style="width: 30px; height: 30px; object-fit: cover;">`;
                    }},
                    { data: 'product_name'},
                    { data: 'product_price', render: function(data, type, row) {
                        return formatToCurrency(data, 'pt-BR', 'BRL');
                    }},
                    { data: 'is_active', render: function(data, type, row) {
                        return data ? '<span class="badge badge-success">Ativo</span>' : '<span class="badge badge-danger">Inativo</span>';
                    }},
                    { data: null, render: function(data, idx, tp){
                        return '<div  class="action-btn text-center">'
                                +'<a href="javascript:void(0)"  onclick="editType('+data.id+')" class="text-primary edit" style="margin-right: 10px;">'
                                    +'<i class="fa fa-edit"></i>'
                                +'</a>'
                                +'<a href="/products/status/'+ data.id +'" class="text-warning delete ms-2" style="margin-right: 10px;">'
                                    +'<i class="fa fa-eye-slash"></i>'
                                +'</a>'
                                +'<a href="javascript:void(0)" onclick="openModalDeleteType('+data.id+')" class="text-danger delete ms-2" style="margin-right: 10px;">'
                                    +'<i class="fa fa-trash"></i>'
                                +'</a>'
                                +'</div>';
                    }},
              ]
          });
        }

        function openModalDeleteType(id_product){
          $("#modal-delete-type").modal('show');
          $("#modal-delete-type-id").val(id_product);
        }

        function deleteType(){

          var id_product = $("#modal-delete-type-id").val();

          $.ajax({
            url : "products/product_delete/"+id_product,
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){

            successmsg("Tipo deletado com sucesso");

            $('#list-types').DataTable().destroy()

            $("#modal-delete-type").modal('hide');

            setTimeout(() => {
                listTypes();
            }, 500);

          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel cancelar esse tipo");
          });
        }

        function editType(id_product){
          $.ajax({
            url : "/products/product_edit/"+id_product,
            type : 'get',
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(data){
                $("#model-product_name").val(data.product_name);
                $("#model-product_price").val(formatToCurrency(data.product_price, 'pt-BR', 'BRL'));
                $("#modal-edit-products-id_product").val(data.id_product);
                if (data.product_image) {
                    $('#previewImageEdit').attr('src', `{{ asset('${data.product_image}') }}`);
                } else {
                    $('#previewImageEdit').attr('src', "{{ asset('images/default-product.jpg') }}");
                }
                $("#modal-edit-types").modal('show');
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Ocorreu um erro!!");
          });
        }

        function updateTypes(){
            var id_product = $("#modal-edit-products-id_product").val();
            let formData = new FormData(document.getElementById('form-modal-edit-types'));
            $.ajax({
                url : "/products/product_edit_update/"+id_product,
                type : 'post',
                data : formData,
                contentType: false,
                processData: false,
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(msg){
                successmsg("Produto editado com sucesso");
                $('#list-types').DataTable().destroy()
                $("#modal-edit-types").modal('hide');
                setTimeout(() => {
                    listTypes();
                }, 500);
            })
            .fail(function(){
                errormsg("Não foi possivel editar o produto");
            });
        }


        function openModalCreateType(){
            $('#modal-create-types').modal('show');
        }


        function createType(){
            let formData = new FormData(document.getElementById('form-modal-create-types'));
            $.ajax({
                url : "/products/store",
                type : 'post',
                data : formData,
                contentType: false,
                processData: false,
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(msg){
                $('#list-types').DataTable().destroy()
                $("#modal-create-types").modal('hide');
                setTimeout(() => {
                    listTypes();
                }, 500);
                successmsg("Produto criado com sucesso!!!");
            })
            .fail(function(){
                errormsg("Não foi possivel criar o produto");
            });
        }
        // Pré-visualização imagem cadastro
        $('#form-modal-create-types #product_image').on('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#previewImageCreate').attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
            } else {
                $('#previewImageCreate').attr('src', "{{ asset('images/default-product.jpg') }}");
            }
        });

        // Pré-visualização imagem edição
        $('#form-modal-edit-types #model-product_image').on('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#previewImageEdit').attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
            } else {
                $('#previewImageEdit').attr('src', "{{ asset('images/default-product.jpg') }}");
            }
        });
    </script>

@endpush
