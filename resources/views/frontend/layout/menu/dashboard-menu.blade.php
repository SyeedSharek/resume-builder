<div class="body-tab-wrap mb-4 d-flex gap-5 align-items-center">
    <div class="navbar-tab-menu">
        <ul class="main-menu">
            <li class="nav-item has-submenu">
                <a href="#" class="dropdown-toggle-arrow">
                    Latest CV
                    <i class="fas fa-chevron-down"></i>
                </a>
                <ul class="submenu">
                    <li><a href="#"><i class="fa-solid fa-pencil icon"></i><span>Edit</span></a></li>
                    <li><a href="#"><i class="fa-solid fa-copy icon"></i><span>Duplicate</span></a></li>
                    <li><a href="#"><i class="fa-solid fa-file-alt icon"></i><span>Review</span></a></li>
                    <li class="has-submenu">
                        <a href="#"><i class="fa-solid fa-folder-open icon"></i><span>Move</span><i
                                class="fas fa-chevron-right arrow-right"></i></a>
                        <ul class="submenu">
                            <li><a href="#">Item 1B</a></li>
                            <li><a href="#">Item 2B</a></li>
                            <li><a href="#">Item 3B</a></li>
                            <li><a href="#">Item 4B</a></li>
                        </ul>
                    </li>
                    <li class="has-submenu">
                        <a href="#"><i class="fa-solid fa-download icon"></i><span>Download</span><i
                                class="fas fa-chevron-right arrow-right"></i></a>
                        <ul class="submenu">
                            <li><a href="#">Download as PDF</a></li>
                            <li><a href="#">Download as DOCX</a></li>
                            <li><a href="#">Download as TXT</a></li>
                        </ul>
                    </li>
                    <li class="submenu-separator">
                        <hr>
                    </li>
                    <li><a href="#" class="danger-action"><i
                                class="fa-solid fa-trash-can icon"></i><span>Delete</span></a></li>
                    <li>
                        <a href="#" class="toggle-item">
                            <span>Searchable</span>
                            <div class="toggle-switch">
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </a>
                    </li>
                </ul>
            </li>

            <li><a href="{{ route('customer.contact') }}" class="">Contact</a>
            </li>
            <li><a href="{{ route('customer.experiences.index') }}" class="">Experience</a></li>
            <li><a href="{{ route('customer.projects.index') }}" class="">Project</a>
            </li>
            <li><a href="{{ route('customer.educations.index') }}" class="">Education</a></li>
            <li><a href="{{ route('customer.certifications.index') }}" class="">Certifications</a></li>
            <li><a href="{{ route('customer.skills.index') }}" class="">Skills</a></li>
            <li><a href="{{ route('customer.summaries.index') }}" class="">Summary</a>
            </li>
            <li><a href="{{ route('customer.enrollments.index') }}" class="">My Courses</a>
            </li>

            <li class="nav-item has-submenu">
                <a href="#" class="dropdown-toggle-arrow icon-only">
                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                        <path d="M9.49609 9H9.50509" stroke="#747474" stroke-width="1.3" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M9.48828 12H9.49728" stroke="#747474" stroke-width="1.3" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M9.5 6H9.509" stroke="#747474" stroke-width="1.3" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path
                            d="M17 9C17 4.85786 13.6421 1.5 9.5 1.5C5.35786 1.5 2 4.85786 2 9C2 13.1421 5.35786 16.5 9.5 16.5C13.6421 16.5 17 13.1421 17 9Z"
                            stroke="#747474" />
                    </svg>
                </a>
                <ul class="submenu">
                    <li><a href="#"><i class="fa-solid fa-check-square icon"></i><span>Project</span></a></li>
                    <li><a href="#"><i class="fa-solid fa-certificate icon"></i><span>Certifications</span></a></li>
                    <li><a href="#"><i class="fa-solid fa-book icon"></i><span>Coursework</span></a></li>
                    <li class="has-submenu">
                        <a href="#"><i class="fa-solid fa-list-check icon"></i><span>Academic</span><i
                                class="fas fa-chevron-right arrow-right"></i></a>
                        <ul class="submenu">
                            <li><a href="#"><i class="fa-solid fa-check-square icon"></i> Awards & Honors</a></li>
                            <li><a href="#"><i class="fa-solid fa-check-square icon"></i> Publications</a></li>
                        </ul>
                    </li>
                    <li class="has-submenu">
                        <a href="#"><i class="fa-solid fa-list-check icon"></i><span>Other</span><i
                                class="fas fa-chevron-right arrow-right"></i></a>
                        <ul class="submenu">
                            <li><a href="#">Other Option 1</a></li>
                            <li><a href="#">Other Option 2</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
    <div class="navbar-tab-menu">
        <ul class="main-menu">
            <li><a href="{{ route('customer.finished.index') }}">Finish Up & Preview</a></li>
            <li><a href="{{ route('customer.cover-letters.index') }}">AI Cover Letter</a></li>
        </ul>
    </div>
</div>
