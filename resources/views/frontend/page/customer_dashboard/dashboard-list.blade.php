@include('frontend.layout.header2')

<main>

    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100 mx-auto">
            <div>
                <div class="header-controls">
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" id="createdDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Created <i class="fas fa-chevron-down ms-2"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="createdDropdown">
                            <li><a class="dropdown-item" href="#">Name</a></li>
                            <li><a class="dropdown-item" href="#">Created</a></li>
                            <li><a class="dropdown-item" href="#">Edited</a></li>
                        </ul>
                    </div>
                    <div class="btn-group gap-2" role="group" aria-label="Layout toggle">
                        <a href="{{ route('customer.dashboard') }}" type="button" class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                <rect width="10" height="10" rx="2" fill="#2C5AA1" />
                                <rect x="12" width="10" height="10" rx="2" fill="#9DD4F3" />
                                <rect x="12" y="12" width="10" height="10" rx="2" fill="#2C5AA1" />
                                <rect y="12" width="10" height="10" rx="2" fill="#9DD4F3" />
                            </svg>
                        </a>
                        <!-- <button type="button" class=" active"><img src="img/filter/line-fliter.png" alt=""></button> -->
                        <a href="{{ route('customer.dashboard_list') }}" type="button" class=" active"><img src="{{ asset('img/filter/line-fliter.png') }}" alt=""></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xxl-12">
                    <div class="create-card create-card-2 mb-3">
                        <button type="button" data-bs-toggle="modal" data-bs-target="#modalOne">
                            <span><i class="fa-solid fa-plus"></i></span>
                            <h3>Create new resume</h3>
                        </button>
                    </div>
                </div>
                <div class="col-xxl-12">
                    <div class="mb-3 d-flex gap-1 justify-content-between align-items-center p-3 border rounded bg-white">
                        <div class="d-flex align-items-center">
                            <img src="img/cv/d-01.png" alt="Resume Thumbnail" class="me-3" style="width: 30px; height: 30px;">
                            <h6>Copy of Chief Marketing Officer</h6>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span>Lead Ux Designer</span>
                            <span>19 hours ago</span>
                            <div class="dropdown">
                                <button class="card-action-btn btn border-0 bg-transparent p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>
                                <ul class="dropdown-menu shadow" aria-labelledby="dropdownMenuButton">
                                    <li><a class="dropdown-item d-flex align-items-center" href="#"><i class="fa-solid fa-gear me-2"></i> Edit</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" href="#"><i class="fa-regular fa-copy me-2"></i> Duplicate</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" href="#"><i class="fa-solid fa-check-double me-2"></i> Review</a></li>

                                    <li class="has-submenu has-submenu-2">
                                        <a class="dropdown-item d-flex align-items-center justify-content-between" href="#">
                                            <span><i class="fa-solid fa-download me-2"></i> Move</span>
                                            <i class="fa-solid fa-chevron-right ms-auto"></i>
                                        </a>
                                        <ul class="submenu submenu-2 submenu-3">
                                            <li><a class="dropdown-item" href="#">My Dashboard</a></li>
                                            <li><a class="dropdown-item" href="#">Create Section</a></li>
                                        </ul>
                                    </li>
                                    <li class="has-submenu has-submenu-2">
                                        <a class="dropdown-item d-flex align-items-center justify-content-between" href="#">
                                            <span><i class="fa-solid fa-download me-2"></i> Download</span>
                                            <i class="fa-solid fa-chevron-right ms-auto"></i>
                                        </a>
                                        <ul class="submenu submenu-2 submenu-3">
                                            <li><a class="dropdown-item" href="#">Download as PDF</a></li>
                                            <li><a class="dropdown-item" href="#">Download as DOCX</a></li>
                                            <li><a class="dropdown-item" href="#">Save to Drive</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item d-flex align-items-center text-danger" href="#"><i class="fa-solid fa-trash-can me-2"></i> Delete</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <div class="dropdown-item d-flex align-items-center justify-content-between">
                                            <span>Searchable</span>
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input" type="checkbox" id="searchableSwitch">
                                                <label class="form-check-label visually-hidden" for="searchableSwitch">Searchable</label>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-12">
                    <div class="mb-3 d-flex gap-1 justify-content-between align-items-center p-3 border rounded bg-white">
                        <div class="d-flex align-items-center">
                            <img src="img/cv/d-01.png" alt="Resume Thumbnail" class="me-3" style="width: 30px; height: 30px;">
                            <h6>Copy of Chief Marketing Officer</h6>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span>Lead Ux Designer</span>
                            <span>19 hours ago</span>
                            <div class="dropdown">
                                <button class="card-action-btn btn border-0 bg-transparent p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>
                                <ul class="dropdown-menu shadow" aria-labelledby="dropdownMenuButton">
                                    <li><a class="dropdown-item d-flex align-items-center" href="#"><i class="fa-solid fa-gear me-2"></i> Edit</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" href="#"><i class="fa-regular fa-copy me-2"></i> Duplicate</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" href="#"><i class="fa-solid fa-check-double me-2"></i> Review</a></li>

                                    <li class="has-submenu has-submenu-2">
                                        <a class="dropdown-item d-flex align-items-center justify-content-between" href="#">
                                            <span><i class="fa-solid fa-download me-2"></i> Move</span>
                                            <i class="fa-solid fa-chevron-right ms-auto"></i>
                                        </a>
                                        <ul class="submenu submenu-2 submenu-3">
                                            <li><a class="dropdown-item" href="#">My Dashboard</a></li>
                                            <li><a class="dropdown-item" href="#">Create Section</a></li>
                                        </ul>
                                    </li>
                                    <li class="has-submenu has-submenu-2">
                                        <a class="dropdown-item d-flex align-items-center justify-content-between" href="#">
                                            <span><i class="fa-solid fa-download me-2"></i> Download</span>
                                            <i class="fa-solid fa-chevron-right ms-auto"></i>
                                        </a>
                                        <ul class="submenu submenu-2 submenu-3">
                                            <li><a class="dropdown-item" href="#">Download as PDF</a></li>
                                            <li><a class="dropdown-item" href="#">Download as DOCX</a></li>
                                            <li><a class="dropdown-item" href="#">Save to Drive</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item d-flex align-items-center text-danger" href="#"><i class="fa-solid fa-trash-can me-2"></i> Delete</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <div class="dropdown-item d-flex align-items-center justify-content-between">
                                            <span>Searchable</span>
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input" type="checkbox" id="searchableSwitch">
                                                <label class="form-check-label visually-hidden" for="searchableSwitch">Searchable</label>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center custom-folder-item">
                <a href="#" class="btn btn-link p-0 me-2 text-decoration-none text-dark">
                    <i class="fa-solid fa-play folder-toggle-icon"></i>
                </a>
                <span class="folder-name me-3">UI/UX</span>
                <a href="#" class="btn btn-link p-0 text-decoration-none text-dark me-2 add-create-card">
                    <i class="fa-solid fa-plus"></i>
                </a>
                <div class="dropdown">
                    <button class="btn btn-link p-0 text-decoration-none text-dark dropdown-toggle-no-caret" type="button" id="folderActionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                    <ul class="dropdown-menu shadow" aria-labelledby="folderActionsDropdown">
                        <li><a class="dropdown-item" href="#">Edit</a></li>
                        <li><a class="dropdown-item" href="#">Deleted</a></li>
                    </ul>
                </div>
            </div>
            <div class="row folder-content">
                <div class="col-xxl-12">
                    <div class="create-card create-card-2 mb-3">
                        <button type="button" data-bs-toggle="modal" data-bs-target="#modalOne">
                            <span><i class="fa-solid fa-plus"></i></span>
                            <h3>Create new resume</h3>
                        </button>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <div class="common-btn">
                    <button type="button" data-bs-toggle="modal" data-bs-target="#modalThree">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M12 8V16M16 12H8" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Add Section</button>
                </div>
                <div class="common-btn">
                    <a href="{{ route('customer.contact') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M12 8V16M16 12H8" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Next Page</a>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================= -->
    <!--                 MODAL ONE                     -->
    <!-- ============================================= -->
    <div class="modal fade" id="modalOne" tabindex="-1" aria-labelledby="modalOneLabel" aria-hidden="true">
        <!-- Vertically centered modal -->
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content common-wrapper">
                <div class="modal-header d-flex justify-content-between border-0">
                    <div>
                        <h4 class="modal-title" id="modalOneLabel">Create a resume section</h4>
                    </div>
                    <div>
                        <button type="button" class="modal-top-close-btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="input-item">
                        <label class="input-label">Resume Name</label>
                        <input type="text" placeholder="Enter here...">
                    </div>
                    <div class="input-item">
                        <label class="input-label">Experience</label>
                        <div class="custom-select-wrapper">
                            <!-- This div is what the user sees -->
                            <div class="custom-select-display">
                                <span class="selected-text">Select</span>
                                <span class="custom-arrow"></span>
                            </div>

                            <!-- The dropdown options are here (hidden by default) -->
                            <ul class="select-options">
                                <li data-value="usa">Experience 1</li>
                                <li data-value="uk">Experience 2</li>
                                <li data-value="ca">Experience 3</li>
                                <li data-value="au">Experience 4</li>
                            </ul>
                        </div>
                    </div>
                    <div class="input-item resume-upload-box">
                        <label class="input-label">Import your resume from LinkedIn</label>
                        <input type="file" class="form-control">
                        <span class="help-text">
                            <i class="fa-solid fa-circle-info text-primary"></i>
                            Don't have a .rezi file? Check out our free Chrome Extension
                            <strong>Profile 2 Resume</strong> to import your LinkedIn profile.
                        </span>
                    </div>
                    <div class="input-item resume-upload-box">
                        <label class="input-label">Import Your Existing Resume</label>
                        <input type="file" class="form-control">
                        <span class="help-text">
                            <i class="fa-solid fa-circle-info text-primary"></i>
                            This process may take up to 60 seconds. Please be patient and
                            keep this page open.
                        </span>
                    </div>
                    <div class="label-wrap d-flex justify-content-between align-items-center gap-3 mb-3">
                        <label class="input-label input-label-2">City</label>
                        <div class="toggle-switch d-flex gap-2 align-items-center mb-2">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span class="slider round"></span>
                            </label>
                        </div>
                    </div>
                    <div class="input-item">
                        <label class="input-label">Job Title</label>
                        <input type="text" placeholder="Enter here...">
                    </div>
                    <div class="input-item">
                        <label class="input-label">Company Name</label>
                        <input type="text" placeholder="Enter here...">
                    </div>
                    <div class="input-item">
                        <label class="input-label">Job Description</label>
                        <textarea placeholder="Write here..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="{{ route('customer.contact') }}" type="button" class="btn btn-primary">Save Changes</a>
                </div>
            </div>
        </div>
    </div>


    <!-- ============================================= -->
    <!--                 MODAL TWO                     -->
    <!-- ============================================= -->
    <div class="modal fade" id="modalTwo" tabindex="-1" aria-labelledby="modalTwoLabel" aria-hidden="true">
        <!-- Vertically centered modal -->
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content common-wrapper">
                <div class="modal-header d-flex justify-content-between border-0">
                    <div>
                        <h4 class="modal-title" id="modalOneLabel">Create a resume</h4>
                    </div>
                    <div>
                        <button type="button" class="modal-top-close-btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="input-item">
                        <label class="input-label">Resume Name</label>
                        <input type="text" placeholder="Enter here...">
                    </div>
                    <div class="input-item">
                        <label class="input-label">Experience</label>
                        <div class="custom-select-wrapper">
                            <!-- This div is what the user sees -->
                            <div class="custom-select-display">
                                <span class="selected-text">Select</span>
                                <span class="custom-arrow"></span>
                            </div>

                            <!-- The dropdown options are here (hidden by default) -->
                            <ul class="select-options">
                                <li data-value="usa">Experience 1</li>
                                <li data-value="uk">Experience 2</li>
                                <li data-value="ca">Experience 3</li>
                                <li data-value="au">Experience 4</li>
                            </ul>
                        </div>
                    </div>
                    <div class="input-item resume-upload-box">
                        <label class="input-label">Import your resume from LinkedIn</label>
                        <input type="file" class="form-control">
                        <span class="help-text">
                            <i class="fa-solid fa-circle-info text-primary"></i>
                            Don't have a .rezi file? Check out our free Chrome Extension
                            <strong>Profile 2 Resume</strong> to import your LinkedIn profile.
                        </span>
                    </div>
                    <div class="input-item resume-upload-box">
                        <label class="input-label">Import Your Existing Resume</label>
                        <input type="file" class="form-control">
                        <span class="help-text">
                            <i class="fa-solid fa-circle-info text-primary"></i>
                            This process may take up to 60 seconds. Please be patient and
                            keep this page open.
                        </span>
                    </div>
                    <div class="label-wrap d-flex justify-content-between align-items-center gap-3 mb-3">
                        <label class="input-label input-label-2">City</label>
                        <div class="toggle-switch d-flex gap-2 align-items-center mb-2">
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span class="slider round"></span>
                            </label>
                        </div>
                    </div>
                    <div class="input-item">
                        <label class="input-label">Job Title</label>
                        <input type="text" placeholder="Enter here...">
                    </div>
                    <div class="input-item">
                        <label class="input-label">Company Name</label>
                        <input type="text" placeholder="Enter here...">
                    </div>
                    <div class="input-item">
                        <label class="input-label">Job Description</label>
                        <textarea placeholder="Write here..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </div>
    </div>


    <!-- ============================================= -->
    <!--                MODAL THREE                    -->
    <!-- ============================================= -->
    <div class="modal fade" id="modalThree" tabindex="-1" aria-labelledby="modalThreeLabel" aria-hidden="true">
        <!-- Vertically centered modal -->
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content common-wrapper">
                <div class="modal-header d-flex justify-content-between border-0">
                    <div>
                        <h4 class="modal-title" id="modalOneLabel">Create a resume section</h4>
                    </div>
                    <div>
                        <button type="button" class="modal-top-close-btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="input-item">
                        <label class="input-label">Section Name</label>
                        <input type="text" placeholder="Enter here...">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

</main>
<script>
    function setupCustomSelect(wrapper) {
        const display = wrapper.querySelector('.custom-select-display');
        const selectedText = wrapper.querySelector('.selected-text');
        const optionsList = wrapper.querySelector('.select-options');
        const options = wrapper.querySelectorAll('.select-options li');
        display.addEventListener('click', (event) => {
            event.stopPropagation();

            closeAllSelects(wrapper);

            wrapper.classList.toggle('open');
            optionsList.style.display = wrapper.classList.contains('open') ? 'block' : 'none';
        });

        options.forEach(option => {
            option.addEventListener('click', function() {

                selectedText.textContent = this.textContent;
                wrapper.classList.remove('open');
                optionsList.style.display = 'none';
            });
        });
    }

    function closeAllSelects(currentSelect = null) {
        document.querySelectorAll('.custom-select-wrapper').forEach(wrapper => {
            if (wrapper !== currentSelect) {
                wrapper.classList.remove('open');
                wrapper.querySelector('.select-options').style.display = 'none';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.custom-select-wrapper').forEach(setupCustomSelect);

        window.addEventListener('click', () => {
            closeAllSelects();
        });
    });
</script>

@include('frontend.layout.footer')
