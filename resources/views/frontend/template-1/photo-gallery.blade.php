<?php
$featuresContent = '';
$featuresTitle = 'Demo Title';
$featuresSubTitle = 'Demo Sub Title';
if (isset($singelWidgetData->widget_content)) {
    $featuresContent = $singelWidgetData->getTranslation('widget_content');
    $featuresTitle = isset($featuresContent['features_main_title']) ? $featuresContent['features_main_title'] : '';
    $featuresSubTitle = isset($featuresContent['features_sub_title']) ? $featuresContent['features_sub_title'] : '';
    $featuresContent = isset($featuresContent['features']) ? $featuresContent['features'] : '';
}
?>
@if($featuresContent)
<!-- Start Photo Gallery Section -->
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title text-center mb-60">
                    <span>
                        Discover Our World in Pictures
                    </span>
                    <h3>A visual journey through our rooms, facilities, and breathtaking surroundings</h3>
                </div>
            </div>
         </div>
    </div>
<div style="margin-top: 100px; margin-bottom: 100px; position: relative;">
    <img src="{{ asset('frontend/img/home1/section-vector4.png') }}" alt="" style="position: absolute; top: 0; right: 0; z-index: -1;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
        <div style="text-align: center; margin-bottom: 60px;">
            <span style="display: block; font-size: 18px; color: #888;">{{ $featuresTitle }}</span>
            <h2 style="font-size: 32px; margin-top: 10px;">{{ $featuresSubTitle }}</h2>
        </div>
        <div style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center;">
            @foreach($featuresContent as $key => $content)
                <div 
                    style="position: relative; width: 100%; max-width: 350px; overflow: hidden; border-radius: 10px; cursor: pointer;"
                    onmouseover="this.querySelector('.overlay').style.opacity='1'; this.querySelector('.overlay').style.visibility='visible';"
                    onmouseout="this.querySelector('.overlay').style.opacity='0'; this.querySelector('.overlay').style.visibility='hidden';"
                    onclick="openModal('{{ asset('uploads/features/' . $content['img']) }}', '{{ addslashes($content['name'] ?? '') }}', '{{ addslashes($content['descriptions'] ?? '') }}')"
                >
                    @if(isset($content['img']))
                        <img src="{{ asset('uploads/features/' . $content['img']) }}" alt="gallery image" style="width: 100%; height: auto; display: block;">
                        <div class="overlay" style="
                            position: absolute;
                            bottom: 0;
                            left: 0;
                            width: 100%;
                            background: rgba(0, 0, 0, 0.6);
                            color: white;
                            padding: 15px;
                            box-sizing: border-box;
                            opacity: 0;
                            visibility: hidden;
                            transition: opacity 0.3s ease;
                        ">
                            <p style="margin: 0; font-size: 18px;">{{ $content['name'] ?? '' }}</p>
                            <p style="margin: 5px 0 0; font-size: 14px;">{{ $content['descriptions'] ?? '' }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modal for large image -->
    <div id="photoModal" style="
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0; top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.8);
        align-items: center;
        justify-content: center;
        padding: 20px;
        box-sizing: border-box;
    " onclick="closeModal(event)">
        <div style="position: relative; max-width: 900px; margin: auto; background: #000; border-radius: 10px; padding: 10px; box-sizing: border-box;">
            <span onclick="closeModal()" style="
                position: absolute;
                top: 10px;
                right: 20px;
                color: white;
                font-size: 30px;
                font-weight: bold;
                cursor: pointer;
                user-select: none;
                z-index: 10000;
            ">&times;</span>
            <img id="modalImg" src="" alt="Large view" style="width: 100%; height: auto; border-radius: 10px; display: block; margin-bottom: 10px;">
            <div id="modalText" style="color: white; text-align: center;">
                <p id="modalTitle" style="font-size: 24px; margin: 0 0 8px 0;"></p>
                <p id="modalDesc" style="font-size: 16px; margin: 0;"></p>
            </div>
        </div>
    </div>
</div>

<script>
    function openModal(imgSrc, title, desc) {
        const modal = document.getElementById('photoModal');
        const modalImg = document.getElementById('modalImg');
        const modalTitle = document.getElementById('modalTitle');
        const modalDesc = document.getElementById('modalDesc');

        modal.style.display = 'flex';  // use flex for centering
        modalImg.src = imgSrc;
        modalTitle.textContent = title;
        modalDesc.textContent = desc;
        // Prevent click inside modal content from closing modal
        modal.querySelector('div').onclick = function(e) {
            e.stopPropagation();
        };
    }

    function closeModal(e) {
        // If event triggered by clicking overlay or close button, close modal
        if (!e || e.target.id === 'photoModal' || e.target.textContent === '×') {
            const modal = document.getElementById('photoModal');
            modal.style.display = 'none';
        }
    }
</script>
<!-- End Photo Gallery Section -->
@endif



