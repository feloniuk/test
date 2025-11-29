<style>
    .overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.7);
        z-index: 999;
        display: block;
    }

    .overlay.hidden {
        display: none;
    }


    .close-button {
        display: none;
        z-index: 999;
        position: absolute;
        top: 15px;
        right: 15px;
        border: none;
        width: 30px;
        height: 30px;
        font-size: 25px;
        cursor: pointer;
        line-height: 30px;
        border-radius: 10px;
        text-align: center;
        transition: background-color 0.3s;
    }

    .overlay .close-button {
        display: block;
    }

    .close-button:hover {
        background-color: {{ $primaryColor }};

    }

    #btn-category {
        width: 15vw;
        user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        /*background: #0a53be;*/
    }

    .categories {
        /*margin: 20px;*/
        /*border: 1px solid #ddd;*/
        padding: 10px;
    }

    body.no-scroll {
        overflow: hidden;
    }

    .overlay-category {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.6); /* Semi-transparent black overlay */
        z-index: 1000;
    }

    .wrapper {
        position: fixed;
        top: 15%;
        left: 2.5vw;
        /*transform: translateX(-50%);*/
        width: fit-content;
        max-width: 95vw;
        height: 80%;
        align-items: stretch;
        /*height: calc(100vh - 100%); !* Assuming header has a height of 100% *!*/
        background-color: rgb(0,0,0,0.5);
        z-index: 5001;
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        color:white;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(7.8px);
        -webkit-backdrop-filter: blur(7.8px);
    }

    #spinner {
        z-index: 9999;
        display: block;
        position: absolute;
        top: 50%;
        left: 50%;
        width: fit-content;
        height: fit-content;
        transform: translate(-50%, -50%);
        font-size: 2em;
        color: #dbdada;
    }

    .fa-spinner {
        animation: spin 1s infinite linear;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    .categories {
        color: black;
        width: 100%;
        max-width: 20rem;
        height: 68vh;
        /* border-right: 1px solid #ddd; */
    }

    .categories .link-wrapper {
        text-align: start;
        margin: auto;
        padding: 8px 10px;
        border-bottom: 1px solid rgba(246, 246, 246, 0.693);
        font-size: 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
        color:white;
    }

    .categories a {
        display: flex;
        color: inherit;
        text-decoration: inherit;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }

    .categories a span {
        text-align: start;
        width: 80%;
        padding-top: 0.2rem;
        padding-bottom: 0.2rem;
    }

    .categories a div {
        width: 20%;
    }

    .categories img {
        width: 25px;
        height: 25px;
    }
    .categories .link-wrapper:hover {
        transform: scale(103%);
        color: #ff6f00;
    }

    .selected-category-focus{
        color: #ff6f00;
        transform: scale(103%);
    }

    .category-wrapper {
        width: auto;
        flex-shrink: 0;
        white-space: nowrap;
        height: fit-content;
        max-height: 100%;
        overflow-y: auto;
        overflow-x: hidden;
        border-right: rgba(0, 0, 0, 0.2) solid 1px;
    }

    .subcategory-wrapper {
        display: none;
        position: relative;
        width: fit-content;
        height: fit-content;
        min-height: 100%;
        max-height: 100%;
        flex-grow: 1;
        overflow: auto;
    }


    .subcategories {
        position: relative;
        color: black;
        width: 100%;
        height: fit-content;
        padding: 0.75rem;
    }

    #image_wrapper {
        width: 10%;
        height: 100%;
        background-color: #00adef;
        background-position: center right;
        filter: brightness(90%);
    }

    .subcategory-level-1 {
        height: 100%;
        text-align: center;
        width: 100%;
        position: relative;
        padding: 1rem 0.5rem 1rem;
        font-weight: bolder;
        margin: 0 auto;
        transition: all .3s;
        background: rgba(255, 255, 255, 0.07);
        border-radius: 10px;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(7.8px);
        -webkit-backdrop-filter: blur(7.8px);
        border: 1px solid rgba(255, 255, 255, 0.2);

    }

    .subcategory-level-1 .category-anim-list {
        transition: all .3s;
        /*margin-left: 20px;  !* indentation for better visual hierarchy *!*/
    }



    .subcategory-level-1 button {
        color: #ff6f00;
        font-size: 0.7rem;
        white-space: nowrap;
    }
    .subcategory-level-1 .subcategory-level-1-title{
        transition: all 0.3s ease;

    }
    .subcategory-level-1 .subcategory-level-1-title:hover {
        /* transform: scale(103%); */
        color:#ff6f00;
        /* font-size: 1.05rem; */
    }

    /*.subcategory-level-1 > div > .subcategory-level-2:nth-child(n+5) {*/
    /*    display: none;*/
    /*}*/

    /*.subcategory-level-1 input[type="checkbox"]:checked ~ div > .subcategory-level-2 {*/
    /*    display: block;*/
    /*}*/






    .subcategory-level-2, .subcategory-level-2 span {
        font-size: 0.8rem;
        color: white;
        margin: auto;
        text-align: start;
        transition: all .3s ease;
        padding-top: 0.3rem;
    }
    .subcategory-level-2 span{
        transition: all 0.3s ease;
    }
    .subcategory-level-2:hover span {
        color:#ff6f00;
    }

    .subcategory-level-2-wrapper {
        padding: 0.3rem 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.4);
    }

    .fixed_category_element {
        max-width: 15rem;

    }

    .fixed_category_element .link-wrapper {
        border: none;
        border-radius: 0px;
    }
</style>


<script async>
    let hoverTimeout = null;
    let currentHoveredCategory = null;
    let currentRequest = null;
    let isLoading = false;
    let subcategoriesCache = {};
    let categoriesData = null;
    let subcategoriesData = null;
    let currentIndex = null;
    const workerData = {data: null};
    const categories_dropdown = document.getElementById('btn-category');
    const category_wrapper = document.getElementById('category-wrapper');
    const subcategory_wrapper = document.getElementById('subcategory-wrapper');
    const top_header = document.getElementById('top_header');
    const main_header = document.getElementById('main_header');
    const bottom_header = document.getElementById('bottom_header');
    const burger_title = document.getElementById('burger-title');
    categories_dropdown.style.position = 'relative';
    const wrapper = document.querySelector('.wrapper');
    const overlayTeg = document.getElementById('overlay-teg');
    const closeButton = document.getElementById('closeOverlay');
    const categoryWorker = new Worker(`/js/category_worker.js`);
    const langPrefix = document.documentElement.lang;
    const subcategoriesDiv = document.querySelector('.subcategories');
    const header_elements = [top_header, main_header, bottom_header];

    function getCombinedHeightOfElements(elements) {
        let totalHeight = 0;
        elements.forEach(element => {
            if (element) {
                totalHeight += element.offsetHeight;
            }
        });
        return totalHeight;
    }

    positionElementBelowOthers(wrapper, header_elements);

    function positionElementBelowOthers(targetElement, elements) {
        const combinedHeight = getCombinedHeightOfElements(elements);
        if(targetElement) {
            targetElement.style.top = `${combinedHeight}px`;
        }
    }

    [closeButton].forEach(element => {
        element.addEventListener('click', () => {
            overlayTeg.classList.remove('overlay');
            closeButton.style.display = 'none';
            hiddeCategories();
        });
    })

    overlayTeg.addEventListener('click',(event)=>{
        if (event.target !== subcategoriesDiv && !subcategoriesDiv.contains(event.target)) {
            overlayTeg.classList.remove('overlay');
        }
        closeButton.style.display = 'none';
        hiddeCategories();
    })
    subcategoriesDiv.addEventListener('click',(event)=>{
        event.stopPropagation();
    })
    function addCategoriesButtonListener(categories) {

        categories_dropdown.addEventListener('click', () => {
            if (categories_dropdown.dataset.active === 'false') {
                categories_dropdown.dataset.active = 'true';
                showCategories(categories);
            } else {
                hiddeCategories();
            }
        })
    }

    async function loadCategories(langPrefix) {

        return fetch(`/categories/load/${langPrefix}`).then(response => {
            if (!response.ok) {
                throw new Error("HTTP error " + response.status);
            }
            return response.json();
        })
            .finally(() => {
                isLoading = false;
            });
    }

    async function loadSubcategories(langPrefix, id) {
        if (isLoading) {
            return null;
        }
        subcategoriesDiv.innerHTML = '';
        showSpinner();
        isLoading = true;
        const response = await fetch(`/categories/load/${langPrefix}/${id}`)
            .finally(() => {
                isLoading = false;
                hideSpinner();
            });
        if (!response.ok) {
            throw new Error("HTTP error " + response.status);
        }
        return response.json();
    }

    function extractCategories(params) {
        let categoriesDiv = document.querySelector('.categories');
        let categoryElement = document.createElement('div');
        let markUpElement = createMarkupSeeAll();
        categoryElement.className = "fixed_category_element absolute";
        categoryElement.append(markUpElement);
        categoriesDiv.appendChild(categoryElement);

        params.forEach((category, index) => {
            const categoryElem = document.createElement('div');
            const markUp = createMarkup(category);
            categoryElem.append(markUp);
            categoryElem.className="text-white";
            categoryElem.addEventListener('mousemove', async function () {
                if (hoverTimeout) {
                    clearTimeout(hoverTimeout);

                }
                currentHoveredCategory = category.id;

                // Если данные еще не кэшированы, загружаем их.
                hoverTimeout = setTimeout(async () => {
                    if (currentHoveredCategory === category.id) {
                        if (!subcategoriesCache[category.id]) {
                            subcategoriesCache[category.id] = await loadSubcategories(langPrefix, category.id);
                        }
                        if (!isLoading) {
                            subcategory_wrapper.style.display = 'flex';
                            subcategory_wrapper.style.minWidth = `calc(95vw - ${category_wrapper.offsetWidth}px)`;
                            displaySubcategories(category.id, category.name, subcategoriesCache[category.id],index + 1);
                        }
                    }
                }, 300);
            });

            categoryElem.addEventListener('mouseleave', function () {
                if (hoverTimeout) {
                    clearTimeout(hoverTimeout);
                    hoverTimeout = null;
                }
            });
            categoriesDiv.appendChild(categoryElem);
        });
    }


    categoryWorker.onmessage = async function ({data}) {
        workerData.data = data;
        if (!categoriesData) {
            categoriesData = data.categories ?? await loadCategories(langPrefix);
            addCategoriesButtonListener(categoriesData);
        } else {
            subcategoriesData = data.subcategories;
        }
    };

    function showCategories(categories) {
        overlayTeg.classList.add('overlay');
        wrapper.style.visibility = 'visible';
        categories_dropdown.dataset.active = 'true';

        extractCategories(categories);
    }
    categoryWorker.postMessage({ langPrefix: langPrefix }); // start worker (get parent categories)

    let cateIndex = null;
    function displaySubcategories(id, name, subcategories, catId) {
        let categoriesDiv = $('.categories');
        if(cateIndex != null){
            categoriesDiv[0].children[cateIndex].children[0].children[0].classList.remove('selected-category-focus');
            categoriesDiv[0].children[cateIndex].children[0].children[1].classList.remove('selected-category-focus');
        }
        categoriesDiv[0].children[catId].children[0].children[0].classList.add('selected-category-focus');
        categoriesDiv[0].children[catId].children[0].children[1].classList.add('selected-category-focus');
        cateIndex = catId;
        closeButton.style.display = 'block';
        const subcategoriesDiv = document.querySelector('.subcategories');
        subcategoriesDiv.innerHTML = '';
        subcategoriesDiv.scrollTop = 0;
        subcategoriesDiv.scrollLeft = 0;
        subcategories.forEach((sub) => {
            const subElem = document.createElement('div');
            const subElemTitle = document.createElement('div');
            const markUp = createMarkupSubcategory(sub);
            subElemTitle.className = "category-anim-list"
            subElemTitle.append(markUp)
            subElemTitle.classList.add('text-white');
            subElemTitle.classList.add('font-bold');
            subElem.classList.add('subcategory-level-1');
            subElemTitle.classList.add('subcategory-level-1-title');
            subElemTitle.classList.add('mb-3');
            subElem.append(subElemTitle);
            subcategoriesDiv.appendChild(subElem);

            if (sub.child && sub.child.length > 0) {
                const sub2ElemsWrap = document.createElement('div');
                sub2ElemsWrap.classList.add('subcategory-level-2-wrapper');

                const displayLimit = sub.child.length > 5 ? 5 : sub.child.length;

                for (let i = 0; i < displayLimit; i++) {
                    const sub2 = sub.child[i];
                    const markUp = createMarkupSubcategory(sub2);
                    const sub2Elem = document.createElement('div');
                    const sub2ElemTitle = document.createElement('span');
                    sub2ElemTitle.classList.add('font-bold');
                    sub2ElemTitle.classList.add('text-white');
                    sub2ElemTitle.append(markUp);
                    sub2Elem.classList.add('subcategory-level-2');
                    sub2Elem.appendChild(sub2ElemTitle);
                    sub2ElemsWrap.appendChild(sub2Elem);
                }

                subElem.appendChild(sub2ElemsWrap);

                if (sub.child.length > 5) {
                    const viewMoreButton = document.createElement('button');
                    viewMoreButton.textContent = 'Show more...';
                    viewMoreButton.style.fontSize = '0.9rem';
                    viewMoreButton.style.marginLeft = '10px';
                    viewMoreButton.style.width = '100%';
                    viewMoreButton.style.marginLeft = '10px';
                    viewMoreButton.addEventListener('click', () => {
                        if (viewMoreButton.textContent === 'Show more...') {
                            for (let i = 5; i < sub.child.length; i++) {
                                const sub2 = sub.child[i];
                                const markUp = createMarkupSubcategory(sub2);
                                const sub2Elem = document.createElement('div');
                                const sub2ElemTitle = document.createElement('span');
                                sub2ElemTitle.append(markUp);
                                sub2Elem.classList.add('subcategory-level-2');
                                sub2Elem.appendChild(sub2ElemTitle);
                                sub2ElemsWrap.appendChild(sub2Elem);
                            }
                            viewMoreButton.textContent = 'Show less...';
                        } else {
                            while (sub2ElemsWrap.children.length > 5) {
                                sub2ElemsWrap.removeChild(sub2ElemsWrap.lastChild);
                            }
                            viewMoreButton.textContent = 'Show more...';
                        }
                    });

                    subElem.appendChild(viewMoreButton);
                }
            }
        });
    }


    function hiddeCategories() {
        subcategory_wrapper.style.display = 'none';
        overlayTeg.classList.remove('overlay');
        wrapper.style.visibility = 'collapse';
        categories_dropdown.dataset.active = 'false';
        document.body.classList.remove('no-scroll');
        const categoriesDiv = document.querySelector('.categories');
        categoriesDiv.innerHTML = '';
        subcategoriesDiv.innerHTML = '';
    }


    function createMarkup(category) {
        const anchor = document.createElement('a');
        const name = document.createElement('span');
        name.className = "{{ languageDirection() == 'ltr' ? 'pl-3' : 'pr-3' }}";
        anchor.className = "link-wrapper";
        anchor.href = `{{ route('site.productSearch', ['categories' => '']) }}${category.slug}`;
        name.textContent = category.name
        anchor.append(name);
        const spanText = document.createElement('span');
        spanText.className = "text-sm cursor-pointer text-one";
        spanText.textContent = category.name;

        const svgElement = document.createElementNS("http://www.w3.org/2000/svg", "svg");
        svgElement.setAttribute("xmlns", "http://www.w3.org/2000/svg");
        svgElement.setAttribute("fill", "none");
        svgElement.setAttribute("viewBox", "0 0 24 24");
        svgElement.setAttribute("stroke-width", "1.5");
        svgElement.setAttribute("stroke", "currentColor");
        svgElement.setAttribute("class", "w-6 h-6");

        const pathElement = document.createElementNS("http://www.w3.org/2000/svg", "path");
        pathElement.setAttribute("stroke-linecap", "round");
        pathElement.setAttribute("stroke-linejoin", "round");
        pathElement.setAttribute("d", "M8.25 4.5l7.5 7.5-7.5 7.5");

        svgElement.appendChild(pathElement);
        anchor.append(svgElement);

        return anchor;
    }
    function createMarkupSeeAll() {
        const anchor = document.createElement('a');
        const name = document.createElement('span');
        name.className = "{{ languageDirection() == 'ltr' ? 'pl-3' : 'pr-3' }}";
        anchor.className = "link-wrapper";
        anchor.href = '/';
        name.textContent = 'See All Categories'
        anchor.append(name);
        const spanText = document.createElement('span');
        spanText.className = "text-sm cursor-pointer text-one";
        spanText.textContent = 'See All Categories';

        const svgElement = document.createElementNS("http://www.w3.org/2000/svg", "svg");
        svgElement.setAttribute("xmlns", "http://www.w3.org/2000/svg");
        svgElement.setAttribute("fill", "none");
        svgElement.setAttribute("viewBox", "0 0 24 24");
        svgElement.setAttribute("stroke-width", "1.5");
        svgElement.setAttribute("stroke", "currentColor");
        svgElement.setAttribute("class", "w-6 h-6 mr-1");
        const pathElement = document.createElementNS("http://www.w3.org/2000/svg", "path");
        pathElement.setAttribute("stroke-linecap", "round");
        pathElement.setAttribute("stroke-linejoin", "round");
        pathElement.setAttribute("d", "M19.5 8.25l-7.5 7.5-7.5-7.5");


        svgElement.appendChild(pathElement);
        anchor.append(svgElement);

        return anchor;
    }
    function createMarkupSubcategory(category) {
        const anchor = document.createElement('a');
        const name = document.createElement('span');
        anchor.className = "{{ languageDirection() == 'ltr' ? 'pl-3' : 'pr-3' }}";
        anchor.className = "link-wrapper";
        anchor.className = "w-full";
        anchor.href = `{{ route('site.productSearch', ['categories' => '']) }}${category.slug}`;
        anchor.textContent = category.name
        // anchor.append(name);
        return anchor;
    }

    function showSpinner() {
        document.getElementById('spinner').style.display = 'block';
    }

    function hideSpinner() {
        document.getElementById('spinner').style.display = 'none';
    }
</script>
