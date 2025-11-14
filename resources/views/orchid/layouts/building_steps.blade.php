@foreach($months as $month)
    <fieldset class="mb-3">
        <div class="col p-0 px-3">
            <legend class="text-body-emphasis">
                {{ mb_ucfirst(Carbon\Carbon::create(null, $month->int_value)->translatedFormat('F')) }}
            </legend>
        </div>
        <div class="bg-white rounded shadow-sm p-4 py-4 d-flex flex-column gap-3">
            <div class="d-flex gap-3 sortable-gallery">
                @foreach($month->fields()->where('name', 'group_month_photo')->orderBy('order')->get() as $photo)
                    <div class="card" style="width: 10.8rem;" data-id="{{$photo->id}}">
                        <div style="height: 6.4rem" class="text-center">
                            <img style="max-height: 100%" class="img-fluid" src="{{$photo->media()->first()?->url()}}" alt="Фото">
                        </div>
                        <div class="d-flex p-2">
                            <button
                                data-controller="button"
                                data-turbo="true"
                                class="btn btn-default gap-2 icon-link text-decoration-none"
                                type="submit"
                                form="post-form"
                                formaction="/admin/pages/main/building_steps/deleteMedia?id={{$photo->id}}"
                                id="field-udalit-photo-{{$photo->id}}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                </svg>
                                Удалить фото
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex flex-column grid d-md-grid form-group align-items-baseline"
                 style="--bs-columns: 3;
                 grid-template-columns: 1fr 160px 160px;">
                <div class="col-12 col-md form-group mb-md-0"></div>
                <div class="col-12 col-md form-group mb-md-0">
                    <button type="button"
                            class="btn btn-default gap-2 icon-link text-decoration-none"
                            formaction="/admin/pages/main/building_steps/addOrEditMedia"
                            id="field-dobavit-media-{{$month->id}}"
                            data-controller="modal-toggle"
                            data-action="click-&gt;modal-toggle#targetModal"
                            data-modal-toggle-open-value="false"
                            data-modal-toggle-title-value="Добавление фото"
                            data-modal-toggle-key-value="addOrEditMediaModal"
                            data-modal-toggle-action-value="/admin/pages/main/building_steps/addOrEditMedia?parent_id={{$month->id}}"
                            data-modal-toggle-parameters-value="{&quot;parent_id&quot;:{{$month->id}}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.25em" height="1.25em" fill="currentColor" class="overflow-visible" viewBox="0 0 16 16" path="plus-square" id="field-dobavit-gruppu-41e35688e4113d7e" role="img" componentname="orchid-icon">
                            <path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"></path>
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path>
                        </svg>
                        Добавить фото
                    </button>
                </div>
                <div class="col-12 col-md form-group mb-md-0">
                    <button
                        data-controller="button"
                        data-turbo="true"
                        class="btn btn-default gap-2 icon-link text-decoration-none"
                        type="submit"
                        form="post-form"
                        formaction="/admin/pages/main/building_steps/deleteGroup?id={{$month->id}}"
                        id="field-udalit-gruppu-{{$month->id}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                            <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                        </svg>
                        Удалить месяц
                    </button>
                </div>
            </div>
        </div>
    </fieldset>
@endforeach
<div class="d-flex flex-column grid d-md-grid form-group align-items-baseline"
     style="--bs-columns: 2;
     grid-template-columns: 1fr 135px;">
    <div class="col-12 col-md form-group mb-md-0"></div>
    <div class="col-12 col-md form-group mb-md-0">
        <button
            data-controller="button"
            data-turbo="true"
            class="btn btn-default gap-2 icon-link text-decoration-none"
            type="submit"
            form="post-form"
            formaction="/admin/pages/main/building_steps/deleteGroup?id={{$month->field_id}}"
            id="field-udalit-gruppu-{{$month->field_id}}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
            </svg>
            Удалить год
        </button>
    </div>
</div>
