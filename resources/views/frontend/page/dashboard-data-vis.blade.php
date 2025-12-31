<?php include "header2.php"; ?>

<main>

    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100">
            <?php include "dashboard-menu.php"; ?>

            <div class="row">
                <div class="col-xxl-3">
                    <div class="profile-thumb position-relative mb-4">
                        <img src="img/proflie/p-02.png" alt="" class="w-100">
                        <div class="video-icon position-absolute">
                            <span><i class="fa-solid fa-play"></i></span>
                        </div>
                    </div>
                    <div class="profile-wrap mb-4">
                        <div class="profile-score d-flex gap-3 align-items-center pb-3 mb-3 border-bottom">
                            <span class="profile-score-svg position-relative">
                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64"
                                    fill="none">
                                    <path
                                        d="M17.816 5.79992C17.2358 4.72807 15.8916 4.32319 14.8623 4.97591C8.648 8.9165 3.96056 14.8945 1.62875 21.921C-0.935503 29.6478 -0.458242 38.0616 2.96335 45.4489C6.38494 52.8362 12.4936 58.6417 20.0454 61.6831C27.5972 64.7245 36.0243 64.7732 43.6108 61.8193C51.1972 58.8653 57.3725 53.1309 60.8793 45.7836C64.386 38.4363 64.9605 30.0286 62.4857 22.2726C60.0109 14.5166 54.673 7.9955 47.5588 4.03711C41.0896 0.437551 33.5939 -0.796699 26.3511 0.502485C25.1514 0.717681 24.435 1.92492 24.7323 3.10693L24.9414 3.93816C25.2387 5.12018 26.4374 5.82772 27.6399 5.62887C33.5781 4.64689 39.699 5.69571 44.996 8.64305C50.9384 11.9494 55.3971 17.3964 57.4642 23.8749C59.5314 30.3533 59.0515 37.3761 56.1224 43.5132C53.1933 49.6503 48.0351 54.4402 41.6983 56.9076C35.3614 59.375 28.3224 59.3343 22.0145 56.7938C15.7066 54.2534 10.6042 49.4042 7.74615 43.2337C4.88815 37.0631 4.4895 30.0353 6.63138 23.5811C8.54067 17.8279 12.3407 12.9161 17.3794 9.62402C18.3997 8.95735 18.8044 7.62551 18.2241 6.55367L17.816 5.79992Z"
                                        fill="#27D0B0" />
                                </svg>
                                <div class="profile-score-number position-absolute">
                                    <h4>92</h4>
                                </div>
                            </span>
                            <div class="profile-content">
                                <h4>Your Rezi score</h4>
                                <p>Needs Improvement</p>
                            </div>
                        </div>
                        <div class="profile-dropdown-wrap">
                            <div class="profile-ex d-flex gap-2 justify-content-between align-items-center pb-3"
                                data-bs-toggle="collapse" data-bs-target="#experience1" aria-expanded="false">
                                <h3><i class="fa-solid fa-play"></i> Your Experience</h3>
                                <span><i class="fa-solid fa-square-plus dropdown-arrow"></i></span>
                            </div>

                            <div class="profile-dropdown p-3 bg-light mb-3 collapse" id="experience1">
                                <div class="d-flex gap-4 align-items-center mb-2">
                                    <span class="d-flex gap-2 align-items-center"><i class="fa-solid fa-lock"></i>
                                        Personal Pronoun </span>
                                    <p class="mb-0 pro-text">pro</p>
                                </div>
                                <div class="d-flex gap-4 align-items-center mb-2">
                                    <span class="d-flex gap-2 align-items-center"><i class="fa-solid fa-lock"></i>
                                        Buzzwords </span>
                                    <p class="mb-0 pro-text">pro</p>
                                </div>
                                <div class="d-flex gap-4 align-items-center mb-2">
                                    <span class="d-flex gap-2 align-items-center"><i class="fa-solid fa-lock"></i>
                                        Passive Voice </span>
                                    <p class="mb-0 pro-text">pro</p>
                                </div>
                                <div class="d-flex gap-4 align-items-center mb-2">
                                    <span class="d-flex gap-2 align-items-center"><i class="fa-solid fa-lock"></i>
                                        Filler Words </span>
                                    <p class="mb-0 pro-text">pro</p>
                                </div>
                                <div class="d-flex gap-4 align-items-center mb-2">
                                    <span class="d-flex gap-2 align-items-center"><i class="fa-solid fa-lock"></i> Wordy
                                        Content</span>
                                    <p class="mb-0 pro-text">pro</p>
                                </div>
                            </div>
                        </div>

                        <div class="profile-ex d-flex gap-2 justify-content-between align-align-items-center pb-3">
                            <div class="profile-lead">
                                <h4 class="mb-1">Data vis tool</h4>
                                <p class="mb-0">Details</p>
                            </div>
                            <a href="#"> <span><i class="fa-solid fa-ellipsis"></i></span></a>
                        </div>

                        <div class="profile-dropdown-wrap mb-3">
                            <div class="profile-ex d-flex gap-2 justify-content-between align-align-items-center"
                                data-bs-toggle="collapse" data-bs-target="#experience2" aria-expanded="false">
                                <h6 class="d-flex gap-2"><i class="fa-solid fa-play"></i> 6 Experiences That You Have
                                    gained</h6>
                            </div>
                            <div class="profile-dropdown p-3 bg-light mb-3 collapse" id="experience2">
                                <div class="d-flex gap-2 align-items-center mb-3 justify-content-between">
                                    <div>
                                        <h6 class="d-flex gap-2 align-items-center mb-1">Personal Pronoun </h6>
                                        <span>Company B, June 2019 - June 2020</span>
                                    </div>
                                    <p class="mb-0"><i class="fa-solid fa-ellipsis"></i></p>
                                </div>
                                <div class="d-flex gap-2 align-items-center mb-3 justify-content-between">
                                    <div>
                                        <h6 class="d-flex gap-2 align-items-center mb-1">Product Designer </h6>
                                        <span>Company C, June 2018 - June 2019</span>
                                    </div>
                                    <p class="mb-0"><i class="fa-solid fa-ellipsis"></i></p>
                                </div>
                                <div class="d-flex gap-2 align-items-center mb-3 justify-content-between">
                                    <div>
                                        <h6 class="d-flex gap-2 align-items-center mb-1">Senior UI/UX Designer </h6>
                                        <span>Company D, June 2017 - June 2018</span>
                                    </div>
                                    <p class="mb-0"><i class="fa-solid fa-ellipsis"></i></p>
                                </div>
                                <div class="d-flex gap-2 align-items-center mb-3 justify-content-between">
                                    <div>
                                        <h6 class="d-flex gap-2 align-items-center mb-1">Designer, Front-end Developer
                                        </h6>
                                        <span>Company E, June 2016 - June 2017</span>
                                    </div>
                                    <p class="mb-0"><i class="fa-solid fa-ellipsis"></i></p>
                                </div>
                                <div class="d-flex gap-2 align-items-center justify-content-between">
                                    <div>
                                        <h6 class="d-flex gap-2 align-items-center mb-1">Spring Class of 2013 Design
                                            Associate </h6>
                                        <span>Company F, June 2015 - June 2016</span>
                                    </div>
                                    <p class="mb-0"><i class="fa-solid fa-ellipsis"></i></p>
                                </div>
                            </div>
                        </div>
                        <div class="label-wrap d-flex justify-content-between align-items-center gap-3 border-top pt-3">
                            <label class="input-label">Sort by Date</label>
                            <div class="toggle-switch">
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-9">
                    <div class="common-wrapper">
                        <h2 class="common-title mb-4">Data Vis Tool</h2>
                        <div class="input-item">
                            <label class="input-label">Give Your Project a Title <span
                                    class="input-require">*</span></label>
                            <input type="text" placeholder="Data vis tool">
                        </div>
                        <div class="input-item">
                            <label class="input-label">IN WHICH ORGANIZATION DID YOU DO DATA VIS TOOL? <span
                                    class="input-require">*</span></label>
                            <input type="text" placeholder="Habitat for Humanity">
                        </div>
                        <div class="input-wrap">
                            <div>
                                <label class="input-label">HOW LONG WERE YOU WITH COMPANY A?</label>
                                <form class="custom-date-range-picker">
                                    <input type="text" class="date-input" name="start_date" placeholder="Start Date" />
                                    <span class="separator-text">To</span>
                                    <input type="text" class="date-input" name="end_date" placeholder="End Date" />
                                </form>
                            </div>

                            <div class="input-item">
                                <label class="input-label">PROJECT URL</label>
                                <input type="text" placeholder="https://www.rezi.ai/">
                            </div>
                        </div>
                        .<div class="input-item">
                            <label class="input-label">For Which Company Did You Work?</label>
                            <div class="input-details">
                                <ul>
                                    <li><span>1.</span> Designed, wireframed, and prototyped a financial app for
                                        Dimensional Investing that allows portfolio managers to track their
                                        funds, which total $637 billion in assets under management.
                                    </li>
                                    <li><span>2.</span> Communicated and presented design decisions and rationale to key
                                        stakeholders.
                                    </li>
                                    <li><span>3.</span> Implemented the Figma design system with 80+ components for
                                        Secureworks, a cybersecurity company majority-owned by
                                        Dell, for teams to share and manage assets.
                                    </li>
                                </ul>
                                <div class="bottom-wrap d-flex justify-content-between align-items-center mt-4">
                                    <div>
                                        <span><i class="fa-solid fa-lightbulb"></i> Aim for a balanced mix of
                                            descriptive and key number bullet points.</span>
                                    </div>
                                    <div class="">
                                        <div class="common-btn">
                                            <a href="#"><i class="fa-solid fa-plus"></i> Apply Suggestion</a>
                                        </div>
                                        <div class="common-btn">
                                            <a href="#"> <i class="fa-brands fa-airbnb"></i> AI Writer Generate</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end align-items-end">
                            <div class="common-btn">
                                <a href="dashboard-education.php"> Save To Experience List</a>
                            </div>
                        </div>
                    </div>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.querySelector('input[name="start_date"]');
    const endDateInput = document.querySelector('input[name="end_date"]');

    const endDatePicker = flatpickr(endDateInput, {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "F j, Y",
        placeholder: "End Date",
    });

    const startDatePicker = flatpickr(startDateInput, {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "F j, Y",
        placeholder: "Start Date",
        onChange: function(selectedDates, dateStr, instance) {
            if (selectedDates[0]) {
                endDatePicker.set('minDate', selectedDates[0]);
            }
        }
    });
});
</script>
<?php include "footer.php"; ?>