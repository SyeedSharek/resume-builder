@include('frontend.layout.header2')

<main>

    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100">
            @include('frontend.layout.menu.dashboard-menu')

            <div class="row">
                <div class="col-xxl-9">
                    <div class="common-wrapper mb-4">
                        <div class="input-item">
                            <div class="input-details">
                                <form action="{{ route('customer.summaries.store') }}" method="POST">
                                    @csrf
                                    <textarea name="summary" class="form-control" rows="5" placeholder="Write your summary here...">{{ $summary->summary ?? '' }}</textarea>

                                    <div
                                        class="bottom-wrap d-flex justify-content-between align-items-center gap-2 mt-4">
                                        <div>
                                            <span><i class="fa-solid fa-lightbulb"></i> Aim for a balanced mix of
                                                descriptive and key number bullet points.</span>
                                        </div>
                                        <div class="">
                                            <div class="common-btn">
                                                <a href="#"><i class="fa-solid fa-plus"></i> Apply suggestion</a>
                                            </div>
                                            <div class="common-btn">
                                                <a href="#"> <i class="fa-brands fa-airbnb"></i> Ai writer
                                                    generate</a>
                                            </div>
                                        </div>
                                    </div>

                            </div>
                        </div>
                        <div class="d-flex justify-content-end align-items-end">
                            <div class="common-btn">

                                <button type="submit">Save Summary</button>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
                <div class="col-xxl-3">

                    <div class="profile-wrap">
                        <div class="profile-score d-flex gap-3 align-items-center pb-3 mb-3 border-bottom">

                            <div class="profile-content">
                                <h4 class="mb-3">Ai Summary Writer</h4>
                                <p>Al writer helps you to write your summary for
                                    a targeted job position. Strange result? Just
                                    regenerate!</p>
                            </div>
                        </div>

                        <div class="label-wrap d-flex justify-content-between align-items-center gap-3 pt-3 mb-2">
                            <label class="input-label">Position Highlight</label>
                            <div class="toggle-switch">
                                <span>from resume</span>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                        <div class="input-item">
                            <div class="custom-select-wrapper">
                                <!-- This div is what the user sees -->
                                <div class="custom-select-display">
                                    <span class="selected-text">Lead UX Designer</span>
                                    <span class="custom-arrow"></span>
                                </div>

                                <!-- The dropdown options are here (hidden by default) -->
                                <ul class="select-options">
                                    <li data-value="fd">Frontend</li>
                                    <li data-value="bd">Backend</li>
                                </ul>
                            </div>
                        </div>
                        <div class="input-item">
                            <label class="input-label">Skills Highlight <span class="input-require">*</span></label>
                            <input type="text" placeholder="Enter Skills">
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

@include('frontend.layout.footer')
