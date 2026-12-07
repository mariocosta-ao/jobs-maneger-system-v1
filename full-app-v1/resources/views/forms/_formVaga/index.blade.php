<div class="tab-content">
    <div id="wizard_Service" class="tab-pane" role="tabpanel">
        <div class="row">
            <div class="col-lg-6 mb-2">
                <div class="form-group">
                    <label class="text-label">Titulo do Emprego</label>
                    <input type="text" name="tituloEmprego" class="form-control" />
                </div>
            </div>
            <div class="col-lg-6 mb-2 d-none">
                <div class="form-group">
                    <label class="text-label">Tempo</label>
                    <input type="text" name="tempoEmprego" class="form-control" value="0"/>
                </div>
            </div>
            <div class="col-lg-6 mb-2">
                <div class="form-group">
                    <label class="text-label">Nome da empresa</label>

                    <select type="text" name="nomeEmresa" id="sub_category_name" class="form-control border rounded">
                        <option>selecione uma opção</option>
                        @foreach ($minhasEmpresas as $item)
                            <option value="{{ $item->nomeEmpresa }}">
                                {{ $item->nomeEmpresa }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-lg-6 mb-2">
                <div class="form-group">
                    <label class="text-label">Imagem da Empresa</label>
                    <input type="file" class="form-control" id="inputGroupPrepend2"
                        aria-describedby="inputGroupPrepend2" name="imagemEmprego" />
                </div>
            </div>
            <div class="col-lg-6 mb-2">
                <div class="form-group">
                    <label class="text-label">Número de Telefone*</label>


                    <select id="sub_category" type="text" name="telefoneEmprego" id="acronym"
                        class="form-control border rounded">

                    </select>
                </div>
            </div>
            <div class="col-lg-6 mb-2">
                <div class="form-group">
                    <label class="text-label">Email*</label>

                    <select type="text" name="emailEmprego" id="email" class="form-control border rounded">
                    </select>

                </div>
            </div>
        </div>
    </div>
    <div id="wizard_Time" class="tab-pane" role="tabpanel">
        <div class="row">
            <div class="col-lg-6 mb-2">
                <div class="form-group">
                    <label class="text-label">Vagas disponíveis*</label>


                    <input type="number" class="form-control" id="inputGroupPrepend2"
                        aria-describedby="inputGroupPrepend2" name="tempoVaga" />
                </div>
            </div>
            <div class="col-lg-6 mb-2">
                <div class="form-group">
                    <label class="text-label"> Disponível até*</label>


                    <input type="date" class="form-control" id="inputGroupPrepend2"
                        aria-describedby="inputGroupPrepend2" name="dataVaga" />

                    </select>
                </div>
            </div>
            <div class="col-lg-12 mb-2">
                <label class="text-label">Descrição do Vaga*</label>
                <div class="form-group">

                    <textarea name="descricaoEmpreego" rows="6" id="editor1" class="form-control  "></textarea>
                </div>
            </div>
        </div>
    </div>
    <div id="wizard_Details" class="tab-pane" role="tabpanel">
        <div class="col-xl-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Predefinir Perfil de canditados</h4>
                </div>
                @include('extra.hablidades.index')
            </div>
        </div>
