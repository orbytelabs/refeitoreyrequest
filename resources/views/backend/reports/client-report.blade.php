<html>
    <header>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css"/>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
    </header>
    <body>
        <div class="table-responsive">
            <table id="example" class="table table-bordered w-100 display text-center">
                <thead class="text-center">
                    <tr class="text-center">
                        <th class="text-center">Data</th>
                        <th class="text-center">Pedido</th>
                        <th class="text-center">Produto</th>
                        <th class="text-center">Qtd</th>
                        <th class="text-center">Unitário</th>
                        <th class="text-center">Total</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach($orders as $o)
                        @if ($loop->last)
                            <tr class="text-center">
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th>Total: </th>
                                <th>R$ {{ number_format($orders->sum('total_amount'),2,',','.') }}</th>
                            </tr>
                        @endif
                        @foreach ($o->orderItems as $p)


                            <tr>
                                <th>{{$o->created_at->format('d/m/Y')}}</th>
                                <th>#{{$o->id}}</th>
                                <th>{{$p?->product?->product_name?? "Produto não encontrado"}}</th>
                                <th>{{$p->quantity}}</th>
                                <th>R$ {{number_format($p->price,2,',','.')}}</th>
                                <th>R$ {{number_format($p->price * $p->quantity,2,',','.')}}</th>
                            </tr>

                        @endforeach
                    @endforeach
                </tfoot>
            </table>
        </div>
    <footer>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
        <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
       <script>
           $(document).ready(function () {
                // 1) Pré-carrega o logo (URL do Blade)
                var logoBase64 = null;
                var logoPromise = fetch("{{ asset('images/icon/logo-hospital.png') }}")
                    .then(function (r) { return r.blob(); })
                    .then(function (blob) {
                    return new Promise(function (resolve) {
                        var reader = new FileReader();
                        reader.onloadend = function () { resolve(reader.result); };
                        reader.readAsDataURL(blob);
                    });
                    })
                    .then(function (dataUrl) {
                    logoBase64 = dataUrl; // base64 pronto pro pdf
                    })
                    .catch(function (e) {
                    console.warn('Não foi possível carregar o logo:', e);
                    logoBase64 = null;
                    });

                // 2) Inicializa a tabela/btn PDF
                var dt = $('#example').DataTable({
                    dom: 'Bfrtip',
                    bFilter: false,
                    order: [[0, 'desc']],
                    buttons: [
                    {
                        text: 'PDF',
                        extend: 'pdfHtml5',
                        title: 'Extrato de pedidos',
                        message: 'Cliente: {{ $orders[0]->client->name }}',
                        download: 'open',
                        exportOptions: { columns: ':visible' },
                        customize: function (doc) {
                        // Insere o logo já pré-carregado (se deu certo)
                        if (logoBase64) {
                            doc.content.splice(0, 0, {
                            margin: [0, 0, 0, 20],
                            alignment: 'center',
                            image: logoBase64,
                            width: 100
                            });
                        }

                        // Acha a tabela gerada
                        var tableNode = doc.content.find(function (c) { return c.table; });
                        if (!tableNode || !tableNode.table) return;

                        // Larguras das colunas (ajuste como quiser)
                        tableNode.table.widths = [
                            '20%', // Data
                            '12%', // Pedido
                            '30%', // Produto
                            '10%', // Qtd
                            '14%', // Unitário
                            '14%'  // Total
                        ];

                        // Cabeçalho centralizado/negrito
                        doc.styles.tableHeader.alignment = 'center';
                        doc.styles.tableHeader.bold = true;

                        // Alinhamentos por coluna nas linhas de dados
                        var body = tableNode.table.body;
                        for (var i = 1; i < body.length; i++) {
                            if (body[i][3]) body[i][3].alignment = 'center'; // Qtd
                            if (body[i][4]) body[i][4].alignment = 'right';  // Unitário
                            if (body[i][5]) body[i][5].alignment = 'right';  // Total
                        }

                        // Layout da tabela (bordas leves)
                        tableNode.layout = {
                            hLineWidth: function (i, node) { return i === 0 || i === node.table.body.length ? 1 : 0.5; },
                            vLineWidth: function () { return 0.5; },
                            hLineColor: function () { return '#cccccc'; },
                            vLineColor: function () { return '#cccccc'; },
                            paddingLeft: function () { return 6; },
                            paddingRight: function () { return 6; },
                            paddingTop: function () { return 4; },
                            paddingBottom: function () { return 4; }
                        };
                        }
                    }
                    ]
                });

                // 3) Se quiser abrir o PDF automaticamente, espera o logo (ou timeout) e clica
                $.when(logoPromise).always(function () {
                    $(".buttons-pdf").click();
                    $(window.document.location).attr('href', '{{route("reports.clients")}}');

                });

            });
        </script>
    </footer>
    </body>
</html>
