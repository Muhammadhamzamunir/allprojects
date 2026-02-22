<style>
    .thumbnail{
        position: relative;
        z-index: 0;
    }

    .thumbnail:hover{
        background-color: transparent;
        z-index: 50;
    }

    .thumbnail span{ /*CSS for enlarged image*/
        position: absolute;
        padding: 5px;
        left: -1000px;
        visibility: hidden;
        color: black;
        text-decoration: none;
    }

    .thumbnail span img{ /*CSS for enlarged image*/
        border-width: 0;
        padding: 2px;
    }

    .thumbnail:hover span{ /*CSS for enlarged image on hover*/
        visibility: visible;
        top: 0;
        left: 100px; /*position where enlarged image should offset horizontally */

    }
    .danger {
        background-color: #ffdddd;
        border-left: 6px solid #f44336;
        border-radius: 10px;
        border-top-left-radius: 0px !important;
    }
    .danger p {
        padding: 15px;
    }

    .preview-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 30px;
        height: 30px;
        display: none;
        cursor: pointer;
    }
    .timeline-one-side{
        max-height: 75vh;
        overflow-y: hidden;
        transition: overflow-y 0.3s ease;
    }
    .timeline-one-side:hover {
        overflow-y: auto;  /* Show vertical scrollbar on hover */
    }
    .second-section{
        height: 24vh;
        overflow-y: hidden;
        transition: overflow-y 0.3s ease;
    }
    .second-section:hover{
        overflow-y: auto;
    }

    /* Ensure the parent of the image is positioned relatively */
    #webcam-images-section {
        position: relative;
    }

    .image-container {
        position: relative;
    }

    .image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .image-container:hover .overlay {
        opacity: 1;
    }

    .icon {
        color: white;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

</style>
@php
    $logs = is_null($logs) ? collect([]) : $logs->sortByDesc('id');
    $notes = is_null($notes) ? collect([]) : $notes;
    $attachments = is_null($attachments) ? collect([]) : $attachments;
    $webcam_images = isset($ticket) ? $ticket?->webcam_images: collect([]);

    foreach ($notes as $note) {
        $logs->push($note);
    }
    foreach ($attachments as $attachment) {
        $logs->push($attachment);
    }

    $merged = $logs->sortByDesc('created_at')->groupBy(function ($model){
                return \Illuminate\Support\Carbon::parse($model->created_at)->format('d F');
            })->map(function ($date){
               return $date->groupBy(function ($model){
                    return \Illuminate\Support\Carbon::parse($model->created_at)->format('h:i A');
                });
            });
@endphp
<div class="card">
    <div class="card-body">
        <div>
            <div class="d-flex justify-content-center">
                <h6 class="font-weight-bolder ms-4">Internal Timeline</h6>
            </div>
            <hr class="horizontal dark mt-0">
            {{--Timeline--}}
            <div class="timeline timeline-one-side {{ count($merged) > 0 ? '' : 'd-none' }}" id="notes-section">
                @foreach($merged as  $date => $times)
                    @if(count($times) > 0)
                        <div class="timeline-block text-center mb-2">
                            <span class="font-weight-bolder text-xs">{{ \Illuminate\Support\Carbon::parse($date)->isToday() ? 'Today' : $date }}</span>
                        </div>
                    @endif

                    @foreach($times as $time => $data)
                        @php
                            $phasePriorities = [
                              'request' => 1,
                              'appointment' => 2,
                              'checkin requires diagnostics' => 4,
                              'checkin' => 3,
                              'diagnostics' => 4,
                              'quote' => 5,
                              'work order' => 6,
                              'invoice' => 7
                          ];

                          // Define model type priorities
                          $typePriorities = [
                              'App\Models\Admin\Log' => 1,
                              'App\Models\Admin\Note' => 2,
                              'App\Models\Admin\Attachment' => 3
                          ];

                          // Perform the sorting
                          $all_instances = $data->sortByDesc(function ($instance) use ($phasePriorities, $typePriorities) {
                              $type = strtolower($instance->type);
                              $class = get_class($instance);

                              // Determine the phase priority
                              $phasePriority = 7; // Default for unrecognized phase
                              foreach ($phasePriorities as $phase => $priority) {
                                  if (str_contains($type, $phase)) {
                                      $phasePriority = $priority;
                                      break;
                                  }
                              }

                               // Specifically set the highest priority for 'invoice' so it appears last
                                if (str_contains($type, 'invoice')) {
                                    $phasePriority = 999; // Arbitrarily large to ensure it is the last item
                                }
                              // Determine the model type priority
                              $typePriority = $typePriorities[$class] ?? 4; // Default for unrecognized model type

                              // Combine phase and type priority into a single sortable value
                              // Phase is more significant, hence it forms the higher order bits of the sort value
                              return $phasePriority * 10 + $typePriority;
                          });

                          $groupedAttachments = [];  // This will store arrays of grouped attachments.
                        $currentGroup = [];
                        @endphp
                        @foreach($all_instances as $key => $instance)

                            @if( 'App\Models\Admin\Attachment' === get_class($instance))
                                    @php
                                        $shouldGroup = false;
                                        if (!$loop->last && isset($all_instances[$key + 1])) {
                                            $next = $all_instances[$key + 1];
                                            if ('App\Models\Admin\Attachment' === get_class($next) && $instance->created_at == $next->created_at) {
                                                $shouldGroup = true;
                                            }
                                        }

                                        // Add current instance to the current group
                                        $currentGroup[] = $instance;

                                        // If the next instance should not be grouped with the current one, finalize the current group.
                                        if (!$shouldGroup) {
                                            $groupedAttachments = $currentGroup;
                                            $currentGroup = [];  // Reset for the next group
                                        }else{
                                            continue;
                                        }
                                    @endphp
                                    @php
                                        $author = \App\Http\Services\Database\UserService::build()->getUserById( $instance->created_by);
                                        $type = $instance->type;
                                           switch ($type){
                                               case 'checkin_attachment':
                                                   $type = 'Checkin Attachments';
                                                   break;
                                               case 'diagnostic_attachment':
                                                   $type = 'Diagnostic Attachments';
                                                   break;
                                               case 'work_order_attachment':
                                                   $type = 'Work Order Attachments';
                                                   break;
                                           }
                                    @endphp
                                    <div class="timeline-block mb-3">
                                            <span class="timeline-step">
                                                <i class="far fa-images text-dark"></i>
                                            </span>
                                        <div class="timeline-content">
                                            <div class="d-flex justify-content-between">
                                                <h6 class="text-dark text-sm font-weight-bold mb-0 w-80">{{ ucwords($type) }}</h6>
                                                <span class="text-xs" style="min-width: 55px"> @displayDate(collect($groupedAttachments)->first()?->created_at, business_setting('time_format'))</span>
                                            </div>
                                            <div class="d-flex flex-wrap mt-1">
                                                @foreach($groupedAttachments as $attachment)
                                                    @php
                                                        $metadata = json_decode($attachment->metadata);
                                                    @endphp
                                                    @if(in_array($metadata->mime_type, ["image/png", "image/jpeg", "image/jpg"]))
                                                        <div class="me-2 my-2 image-container"  style="width: 50px; height: 50px; border: 1px solid #ffff;">
                                                            <img src="{{ asset('files/'.$metadata->file_name) }}" style="border-radius: 0.5rem;"/>
                                                            <div class="overlay">
                                                                <a onclick="previewImage('{{ asset('files/'.$metadata->file_name) }}')" class="icon me-2" data-bs-toggle="modal" data-bs-target="#imagePreviewModal" data-bs-placement="top" title="Preview"><i class="fas fa-eye "></i></a>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="me-2 my-2 image-container"  style="width: 50px; height: 50px; border: 1px solid #ffff;">
                                                            <i class="far fa-file-pdf" style="font-size: 50px"></i>
                                                            <div class="overlay">
                                                                <a href="{{ route('attachment.download', $attachment) }}" class="icon me-2" title="Download"><i class="fas fa-download"></i></a>
                                                            </div>
                                                        </div>
                                                    @endif

                                                @endforeach
                                            </div>
                                            <small class="text-secondary text-xs d-flex justify-content-start mb-3 mt-1">
                                                <i class="far fa-user-circle d-flex align-items-center me-1"></i>
                                                <span class="text-secondary text-xs  me-1">{{ $author->full_name }}</span>
                                            </small>
                                        </div>
                                    </div>
                            @elseif( 'App\Models\Admin\Note' === get_class($instance))
                                    <div class="timeline-block mb-3">
                                            <span class="timeline-step">
                                                <i class="fas fa-comment-alt text-secondary"></i>
                                            </span>
                                        <div class="timeline-content">
                                            <div class="d-flex justify-content-between">
                                                <h6 class="text-dark text-sm font-weight-bold mb-0 w-80">{{ ucwords($instance->type) }}</h6>
                                                <span class="text-xs"> @displayDate($instance->created_at, business_setting('time_format'))</span>
                                            </div>
                                            <small class="text-xs">{{ $instance->metadata }}</small>
                                            <small class="text-secondary text-xs d-flex justify-content-start mb-3 mt-1">
                                                @php
                                                    $author = \App\Http\Services\Database\UserService::build()->getUserById($instance->created_by);
                                                @endphp
                                                <i class="far fa-user-circle d-flex align-items-center me-1"></i>
                                                <span class="text-secondary text-xs  me-1">{{ $author->full_name }}</span>
                                            </small>
                                        </div>
                                    </div>
                                @elseif( 'App\Models\Admin\Log' === get_class($instance))
                                    @php
                                        $metadata = json_decode($instance->metadata);
                                    @endphp
                                    <div class="timeline-block mb-3">
                                            <span class="timeline-step">
                                                <i class="fas fa-{{ $metadata->icon }} text-{{ $metadata->type }}"></i>
                                            </span>
                                        <div class="timeline-content">
                                            <div class="d-flex justify-content-between">
                                                <h6 class="text-dark text-sm font-weight-bold mb-0 w-80">{{ $instance->type }}</h6>
                                                <span class="text-xs"> @displayDate($instance->created_at, business_setting('time_format'))</span>
                                            </div>
                                            <small class="text-secondary text-xs d-flex justify-content-start mb-3 mt-1">
                                                @php
                                                    $author = \App\Http\Services\Database\UserService::build()->getUserById($metadata->by);
                                                @endphp
                                                <i class="far fa-user-circle d-flex align-items-center me-1"></i>
                                                <span class="text-secondary text-xs  me-1">{{ $author->full_name }}</span>
                                            </small>
                                        </div>
                                    </div>
                            @endif
                        @endforeach
                    @endforeach
                @endforeach
            </div>
            <h6 class="font-weight-bold opacity-7 ms-4 text-center {{ count($merged) > 0 ? 'd-none' : '' }}" id="no-activity-section">No Activity</h6>
            <hr class="horizontal dark mt-0">
            <div>
                <div class="nav nav-tabs justify-content-start border-secondary mb-2">
                    <a class="nav-item nav-link text-bold font-weight-bolder text-sm active" data-toggle="tab" id="tab-pane-1-action" href="#tab-pane-1">
                        <i class="far fa-images"></i> Gallery
                    </a>
                    <a class="nav-item nav-link text-bold font-weight-bolder text-sm" data-toggle="tab" id="tab-pane-2-action" href="#tab-pane-2"> <i class="fas fa-comment-alt"></i> Notes</a>
                    <a class="nav-item nav-link text-bold font-weight-bolder text-sm" data-toggle="tab" id="tab-pane-3-action" href="#tab-pane-3"><i class="fas fa-paperclip"></i> Attachments</a>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active second-section" id="tab-pane-1">
                        @if(isset($ticket))
                            <div class="px-2 text-end">
                                <a id="captureImageAction" class="text-xs" data-bs-toggle="modal" data-bs-target="#captureImage" data-bs-placement="top" title="Camera">
                                    <i class="fas fa-camera text-dark"></i> Webcam
                                </a>
                            </div>
                        @endif
                        <div class="d-flex flex-wrap mt-1" id="webcam-images-section">
                            @foreach($webcam_images as $image)
                                @php
                                    $actual_image = \Illuminate\Support\Facades\Storage::disk('public')->get("/images/webcam/".$image->image);
                                    $image_path = \Illuminate\Support\Facades\Storage::disk('public')->path("/images/webcam/".$image->image);
                                    $path = env('APP_URL')."/storage".explode('storage', $image_path)[1];
                                @endphp
                                <div class="mx-1 my-1 image-container"  style="width: 100px">
                                    <img src="{{ $actual_image }}" />
                                    <div class="overlay">
                                        <a onclick="previewImage('{{ $path }}')" class="icon me-2" data-bs-toggle="modal" data-bs-target="#imagePreviewModal" data-bs-placement="top" title="Preview"><i class="fas fa-eye "></i></a>
                                        <a onclick="removeImage(event, '{{ $image->id  }}')" class="icon bg-transparent" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove"><i class="fas fa-trash "></i></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="tab-pane fade show second-section" id="tab-pane-2">
                        <textarea class="w-95 text-sm mt-2" id="add-notes-input" style="height: 75px"></textarea>
                        <div class="d-flex justify-content-between inline-flex w-95">
                            <div class="form-check ms-2" style="width: fit-content">
                                <input class="form-check-input rounded-0" type="checkbox" id="add_note_type">
                                <label class="col-form-label-sm"> Show on Receipt</label>
                            </div>
                            <button type="button" onclick="addGeneralNote('General Note')" class="btn btn-sm bg-primary text-white p-2 text-end"><span class="text-xxs">Add Note</span></button>
                        </div>
                    </div>
                    <div class="tab-pane fade show second-section" id="tab-pane-3">
                        <div class="mb-3">
                            <div id="attachments_form_section">
                                @csrf
                                <div class="dz-default dz-message" style="margin: 0.5em 0;">
                                    <i class="fas fa-cloud-upload-alt" style="font-size: 32px"></i>
                                    <h6>Drag and Drop files here</h6>
                                    <p class="text-sm">(Max: 5MB)</p>
                                    <p class="text-xs">Allowed: .jpeg, jpg, .png .pdf .docx</p>
                                    <input type="hidden" name="type" value="checkin">
                                </div>
                            </div>
                            <div id="preview"></div>
                        </div>
                        @if(isset($attachments))
                            @foreach($attachments as $key => $attachment)
                                @php
                                    $metadata = json_decode($attachment->metadata);
                                @endphp

                                <div class="d-flex align-items-center row-hover p-2 mb-1">
                                    <div class="w-20">
                                        @if(in_array($metadata->mime_type, ["image/png", "image/jpeg", "image/jpg"]))
                                            <img src="{{ asset('files/'.$metadata->file_name) }}" style="border-radius: 0.5rem; width: 50px; height: 50px"/>
                                        @else
                                            <i class="far fa-file-pdf" style="font-size: 40px"></i>
                                        @endif
                                    </div>
                                    <div class="w-80">
                                        <span class="font-weight-bolder text-xs">{{ $metadata->file_name }}</span>
                                        <span class="d-flex text-xs">
                                        <span>Added {{ \Illuminate\Support\Carbon::parse($attachment?->created_at)->diffForHumans() }}</span>
                                            <div class="d-flex ms-2">
                                                @if(in_array($metadata->mime_type, ["image/png", "image/jpeg", "image/jpg"]))
                                                    <a onclick="previewImage('{{ asset('files/'.$metadata->file_name) }}')" class="text-xs me-1" data-bs-toggle="modal" data-bs-target="#imagePreviewModal" data-bs-placement="top"><i class="fas fa-eye"></i> <u>Preview</u></a>
                                                @else
                                                    <a href="{{ route('attachment.download', $attachment) }}" class="text-xs me-1"><i class="fas fa-download"></i> <u>Download</u></a>
                                                @endif
                                                <a href="{{ route('attachment.delete', $attachment) }}" class="text-xs"><i class="fas fa-trash"></i> <u>Delete</u></a>
                                            </div>
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        @endif
{{--                        <div class="row d-flex justify-content-center w-95">--}}
{{--                            <div class="image-uploader mt-3" style="cursor: pointer">--}}
{{--                            </div>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>
            <div class="modal fade" id="captureImage" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6" align="center">
                                        <label>Capture live photo</label>
                                        <div id="my_camera" class="pre_capture_frame" ></div>
                                        <input type="hidden" name="captured_image_data" id="captured_image_data">
                                        <br>
                                        <input type="button" class="btn btn-info btn-round btn-file" value="Take Snapshot" onClick="take_snapshot()">
                                    </div>
                                    <div class="col-lg-6 text-center">
                                        <label class="mb-3">Result</label>
                                        <div id="results" >
                                            <img style="width: 350px;" class="after_capture_frame" src="{{ asset('assets/img/image_placeholder.jpg') }}" />
                                        </div>
                                        <small class="text-xs text-danger d-none" id="capture-error">Please Capture Image</small>
                                        <br>
                                        <button type="button" class="btn btn-success" onclick="saveSnap()">Save Picture</button>
                                    </div>
                                </div><!--  end row -->
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>

<div class="modal fade" id="imagePreviewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-fullscreen" role="document">
        <div class="modal-content bg-transparent">
            <div class="modal-body text-center">
                <div class="row">
                    <div class="col-12 text-end">
                        <button type="button" id="closeImagePreviewModal" class="close bg-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="text-white text-lg">&times;</span>
                        </button>
                    </div>
                </div>
                <img id="main-image" src="" alt="">
            </div>
        </div>
    </div>
</div>
<script>
    var attachments_dropzone;
    $(document).ready(function () {
        (function () {
            $('#attachments_form_section').wrap('<form method="post" enctype="multipart/form-data" action="/" id="attachments_form" class="dropzone"></form>');
        })();

        Dropzone.autoDiscover = false;
        attachments_dropzone = new Dropzone("#attachments_form", {
            thumbnailWidth: 200,
            maxFilesize:10,
            parallelUploads: 25,
            maxFiles: 25,
            autoProcessQueue: false,
            uploadMultiple: true,
            addRemoveLinks: true,
            acceptedFiles:".jpeg, .jpg, .png, .pdf, .docx",
            previewTemplate: document.getElementById('custom-preview').innerHTML,
            init: function() {
                this.on("addedfile", function(file) {
                    // Check if the file is an image and has a preview element.
                    if (file.type.startsWith('image/') && file.previewElement) {
                        file.previewElement.addEventListener("click", function(e) {
                            e.preventDefault();
                            var assetPath = "{{ asset('files/') }}"; // Get the asset path from Laravel
                            var fileUrl = assetPath + '/' + file.name
                            // Set the src of the image in the modal and show the modal
                            $('#main-image').attr('src', fileUrl);
                            $('#imagePreviewModal').modal('show');
                        });
                    }
                });
            }
        });
        attachments_dropzone.on("thumbnail", function(file, dataUrl) {
            file.dataURL = dataUrl;
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        const timeline = document.querySelector('.timeline');
        const lastBlock = document.querySelector('.timeline-block:last-child');
        const pseudoHeight = lastBlock.offsetTop + lastBlock.offsetHeight - timeline.offsetTop;

        const styleElem = document.head.appendChild(document.createElement("style"));
        styleElem.innerHTML = `.timeline:before {height: ${pseudoHeight}px;}`;
    });

    {{--$('.image-uploader').imageUploader({--}}
    {{--    preloaded: [--}}
    {{--        @if(isset($attachments))--}}
    {{--            @foreach($attachments as $key => $attachment)--}}
    {{--            @php--}}
    {{--                $metadata = json_decode($attachment->metadata);--}}
    {{--            @endphp--}}
    {{--                { id: {{ $key+1 }}, src: '{{ asset('files/'.$metadata->file_name) }}'},--}}
    {{--            @endforeach--}}
    {{--        @endif--}}
    {{--    ]--}}
    {{--});--}}
    function previewImage(image){
        $("#main-image").attr("src", image);
    }
    function removeImage(e, image){
        e.preventDefault();
        $.ajax({
            type: "DELETE",
            url: "{{ route('webcam-image.index') }}"+`/${image}`,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(data) {
                showSuccess();
                window.location.reload();
            },
            error: function (){
                showError();
            }
        });
    }
    function getCurrentUser(){
        return '{{app('user')->full_name}}';
    }
    function getCurrentTime(){
        return '{{ \Illuminate\Support\Carbon::now()->format('h:i A') }}';
    }
    function addGeneralNote(type){
        if($('#add-notes-input').val() != ""){
            if($('#notes-section').hasClass('d-none')){
                $('#notes-section').removeClass('d-none').append(`
                    <div class="timeline-block text-center mb-2">
                        <span class="font-weight-bolder text-xs">{{ 'Today' }}</span>
                    </div>
                `);
            }
            if(!$('#no-activity-section').hasClass('d-none')){
                $('#no-activity-section').addClass('d-none')
            }

            let notes = $('#add-notes-input').val();
            if(notes.search(':') != -1){
                type = notes.split(':')[0];
                notes = notes.split(':')[1];
            }
            $('#add-notes-input').val("");

            $('#notes-section .timeline-block:first').after(`
                    <div class="timeline-block mb-3">
                        <span class="timeline-step">
                            <i class="fas fa-sticky-note"></i>
                        </span>
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between">
                                <h6 class="text-dark text-sm font-weight-bold mb-0 w-80">${type}</h6>
                                <span class="text-xs">`+getCurrentTime()+`</span>
                            </div>
                            <p class="text-dark text-sm mb-0">
                                ${notes}
                            </p>
                            <small class="text-secondary text-xs d-flex justify-content-start mb-3 mt-1">
                            <i class="far fa-user-circle d-flex align-items-center me-1"></i>
                            <span class="text-secondary text-xs  me-1">`+getCurrentUser()+`</span>
                            </small>
                        </div>
                    </div>
                <input type="hidden" class="c-note" value="`+type+`|`+getCurrentUser()+`|`+`{{ Timezone::convertToLocal(`+getCurrentTime()+`, 'Y-m-d g:i A') }}`+`|`+notes+`|`+false+`">
            `);
        }
    }

    $('#captureImageAction').click(function (){
        document.getElementById('results').innerHTML =
            '<img style="width: 350px;" class="after_capture_frame" src="{{ asset('assets/img/image_placeholder.jpg') }}" />';
    });

    navigator.mediaDevices.getUserMedia({ video: true })
        .then((stream) => {
            // Configure a few settings and attach camera 250x187
            Webcam.set({
                width: 350,
                height: 287,
                image_format: 'jpeg',
                jpeg_quality: 90
            });
            Webcam.attach( '#my_camera' );
        })
        .catch((error) => {
            let errorMessage = "";
            // Handle error and inform the user
            if (error.name === "NotAllowedError") {
                errorMessage = "Webcam access was denied.";
            } else {
                errorMessage = "An error occurred while trying to access the webcam.";
            }
            $('#my_camera').append(`<br>
                <span class="text-xs font-weight-bold text-danger">${errorMessage} <br>
                    <ol>
                        <li class="text-start"> Save your current page.</li>
                        <li class="text-start"> Please allow access to use this feature.</li>
                        <li class="text-start"> This page may need to be reloaded before the new settings take effect.</li>
                    </ol>
                </span>
            `);
        });

    function take_snapshot() {
        // play sound effect
        //shutter.play();
        // take snapshot and get image data
        Webcam.snap( function(data_uri) {
            // display results in page
            document.getElementById('results').innerHTML =
                '<img style="width: 350px;" class="after_capture_frame" src="'+data_uri+'"/>';
            $("#captured_image_data").val(data_uri);
        });
    }

    function saveSnap(){
        var base64data = $("#captured_image_data").val();
           if(base64data === ""){
               $('#capture-error').removeClass('d-none');
               return;
           }else{
               $('#capture-error').addClass('d-none');
           }
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ route('webcam-image.store') }}",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: {
                image: base64data,
                ticket: '{{ $ticket?->id }}',
            },
            success: function(xhr) {
                showSuccess();
                $('#webcam-images-section').append(`
                    <div class="mx-1 my-1 image-container"  style="width: 100px">
                        <img src="${base64data}" />
                        <div class="overlay">
                            <a onclick="previewImage('${base64data}')" class="icon me-2" data-bs-toggle="modal" data-bs-target="#imagePreviewModal" data-bs-placement="top" title="Preview"><i class="fas fa-eye "></i></a>
                            <a onclick="removeImage(event, '${xhr.data.id}')" class="icon bg-transparent" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove"><i class="fas fa-trash "></i></a>
                        </div>
                    </div>
               `);
            },
            error: function (){
                showError();
            }
        });
    }
</script>
