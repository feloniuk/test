<script async type="text/javascript">
    `use strict`
    //
    // $('.border-b').hover(
    //     function() {
    //         // Получаем значение атрибута data-id при наведении на элемент
    //         var dataIdValue = $(this).data('id');
    //         console.log('12' + dataIdValue);
    //         // Добавьте здесь другие действия по вашему желанию
    //     },
    //     function() {
    //         // Код, который выполнится при уходе курсора с элемента
    //         console.log('12');
    //         // Добавьте здесь другие действия по вашему желанию
    //     }
    // );


    document.addEventListener("DOMContentLoaded", function () {
        const overlay = document.querySelector('#overlay-category'),
            categoriesBtn = document.querySelector('#btn-category'),
            allCategoriesWrapper = document.querySelector('#all-categories-wrapper'),
            categoriesWrapper = document.querySelector('#categories-wrapper'),
            childCategoriesWrapper = document.querySelector('#child-categories-wrapper'),
            showMoreCategoriesBtn = document.querySelectorAll('.show-more-category-list'),
            homepageCategoriesWrapper = document.querySelector('.menu-full-details'),
            parentCategoriesList = document.querySelector('.parent-category-list'),
            svgElement = document.querySelector('#my-svg'),
            parentSpinner = document.querySelector('#parentSpinner'),
            childSpinner = document.querySelector('#childSpinner');

        let triggerOnHoverHomepageCategory = false,
            timerID = null;


        /* Events */
        if ((categoriesBtn !== null && categoriesBtn !== undefined) && (overlay !== null && overlay !== undefined)) {
            categoriesBtn.addEventListener("click", clickOnCategoryBtnHandler);
            overlay.addEventListener("click", clickCloseCategoryHandler);


        }
        if ((homepageCategoriesWrapper !== null && homepageCategoriesWrapper !== undefined) && (overlay !== null && overlay !== undefined))
            homepageCategoriesWrapper.addEventListener("click", clickOnHomepageCategoryHandler)
        if (parentCategoriesList !== null && parentCategoriesList !== undefined) {
            parentCategoriesList.addEventListener('mouseover', hoverOnCategoryHandler);
            parentCategoriesList.addEventListener('mouseleave', () => {
                categoriesWrapper.classList.remove('overflow-y-hidden')
            });

        }
        if (showMoreCategoriesBtn !== null && showMoreCategoriesBtn !== undefined) {
            showMoreCategoriesBtn.forEach(link => {
                link.addEventListener('click', showMoreCategoriesHandler);
            })

        }
        window.addEventListener('resize', changePositionCategories);
        window.addEventListener('scroll', positionCheckCategoriesBtnHandler);
        svgElement.addEventListener("click", handleSvgElementClick);

        function handleSvgElementClick() {
            if (window.innerWidth >= 768) {
            let loadedList = document.querySelector('.parent-loaded');
            if (loadedList === null || loadedList === undefined) {
            loadParentCategories();
            }
            openCategories();
            }
        }

        function addClickListener() {
            svgElement.addEventListener('click', function(e) {
            classOpen.forEach(e => e.classList.add('active'));
            });
        }

        function handleSvgElementClickMobile() {
            if (window.innerWidth <= 767) {
                addClickListener();
            } else {

                svgElement.removeEventListener('click', function(e) {
                classOpen.forEach(e => e.classList.add('active'));
                });
            }
        }

        handleSvgElementClickMobile();

            window.addEventListener('resize', handleSvgElementClickMobile);

        /* Handlers */
        function clickOnCategoryBtnHandler(evt) {
            if (evt.target.closest('a') == null) {
                let loadedList = document.querySelector('.parent-loaded');
                if (loadedList === null || loadedList === undefined) {
                    loadParentCategories();

                }
                openCategories();
            }


        }

        function clickCloseCategoryHandler(evt) {
            closeCategories();


        }

        function hoverOnCategoryHandler(evt) {
            if (!categoriesWrapper.classList.contains('overflow-y-auto')) categoriesWrapper.classList.add('overflow-y-auto');
            const target = evt.target,
                li = target.closest('li')
            openCategories(li);
        }

        function showMoreCategoriesHandler(evt) {
            evt.preventDefault();
            const clickedItem = this,
                nestedList = clickedItem.previousElementSibling;
            if (!nestedList.classList.contains('showed')) {
                nestedList.classList.remove('categories-child-height');
                clickedItem.textContent = 'Show less';
                nestedList.classList.add('showed');

            } else {
                nestedList.classList.add('categories-child-height');
                nestedList.classList.remove('showed');
                clickedItem.textContent = 'Show more';


            }
        }

        function clickOnHomepageCategoryHandler(evt) {
            const link = evt.target.closest('.expand-button');
            if (link === null || link === undefined) evt.preventDefault();

            resetHover();
            triggerOnHoverHomepageCategory = true;
            const target = evt.target,
                btnLi = target.closest('button'),
                hoveredLi = target.closest('li');
            if (btnLi !== null && btnLi.classList.contains('hovered-category-triger-js')) {
                if (triggerOnHoverHomepageCategory) {
                    timerID = setTimeout(openCategories, 1000, hoveredLi);

                }
            }
        }

        /* Functions */
        function showCategoryWrapper() {
            categoriesWrapper.classList.remove('hidden');
            allCategoriesWrapper.classList.remove('hidden');
            childCategoriesWrapper.classList.remove('hidden');
            categoriesWrapper.style.zIndex = 61;
            childCategoriesWrapper.style.zIndex = 62;
            if (language_direction === 'ltr') childCategoriesWrapper.style.left = categoriesWrapper.offsetWidth + "px";
            else childCategoriesWrapper.style.left = -childCategoriesWrapper.offsetWidth + "px";


        }

        function showChildCategories(childCategories) {
            childCategories.forEach(childCategory => {
                childCategory.classList.remove('hidden');
            })
        }

        function hideChildCategories(childCategories) {
            childCategories.forEach(childCategory => {
                childCategory.classList.add('hidden');
            })

        }

        function showCategoriesConcreteParentCategory(li) {
            if (li !== null && li !== undefined) {
                let dataId = li.dataset.id,
                    allChildCategories = document.querySelectorAll(`.categories-child-list`),
                    childCategories = document.querySelectorAll(`.categories-child-list[data-parent-category="${dataId}"]`);
                if (showChildCategories !== null && showChildCategories.length > 0) {
                    hideChildCategories(allChildCategories);
                    showChildCategories(childCategories);
                }

            }

        }

        function positionCategoriesWrapper(wrapper, trigger, offset) {
            const top = trigger?.getBoundingClientRect()?.top || 0;
            const height = categoriesBtn.offsetHeight;
            wrapper.style.top = `${top - height - offset}px`;
            wrapper.classList.remove('hidden');
        }

        function addPositioningClickListener(trigger, offset) {
            return function () {
            [categoriesWrapper, childCategoriesWrapper].forEach(wrapper => positionCategoriesWrapper(wrapper, trigger, offset));
            };
        }

        function openCategories(li) {
            categoriesBtn.dataset.active = 'true';
            let active = categoriesBtn.dataset.active === 'true';

            if (active) {
                document.body.classList.add('overflow-hidden');
                overlay.classList.remove('hidden');
                resetHover();
                changePositionCategories();
                showCategoryWrapper();
                // initFirstCategory(li);

            }

        }

        function closeCategories() {
            allCategoriesWrapper.classList.add('hidden');
            categoriesWrapper.classList.add('hidden');
            childCategoriesWrapper.classList.add('hidden');
            allCategoriesWrapper.style.zIndex = null;
            categoriesWrapper.style.zIndex = null;
            childCategoriesWrapper.style.zIndex = null;


            allCategoriesWrapper.style.top = null;
            allCategoriesWrapper.style.left = null;
            allCategoriesWrapper.style.right = null;
            allCategoriesWrapper.style.bottom = null;

            categoriesWrapper.style.top = null;
            categoriesWrapper.style.left = null;
            categoriesWrapper.style.right = null;
            categoriesWrapper.style.bottom = null;


            categoriesBtn.dataset.active = 'false';
            overlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            triggerOnHoverHomepageCategory = false;
            clearTimeout(timerID);
            timerID = null;
        }

        function initFirstCategory(li) {
            if (li === undefined) li = parentCategoriesList.querySelector('li');
            parentCategoriesList.querySelector(`li[data-id="${li.dataset.id}"]`).classList.add('category-hovered');
            showCategoriesConcreteParentCategory(li);


        }

        function resetHover() {
            let hoveredCategories = document.querySelectorAll('.category-hovered');
            hoveredCategories.forEach(hoveredItems => {
                hoveredItems.classList.remove('category-hovered')
            })

        }


        function changePositionCategories() {
            let coords = categoriesBtn.getBoundingClientRect(),
                left = coords.left + scrollX,
                right = coords.y + scrollX,
                top = coords.top + scrollY,
                bottom = coords.bottom + scrollY;

            let coordsCategoriesWrapper = categoriesWrapper.getBoundingClientRect(),
                leftCategoriesWrapper = coordsCategoriesWrapper.left + scrollX,
                rightCategoriesWrapper = coordsCategoriesWrapper.right + scrollX,
                topCategoriesWrapper = coordsCategoriesWrapper.top + scrollY,
                bottomCategoriesWrapper = coordsCategoriesWrapper.bottom + scrollY;
            if (language_direction === 'ltr') childCategoriesWrapper.style.left = categoriesWrapper.offsetWidth + "px";
            else childCategoriesWrapper.style.left = -childCategoriesWrapper.offsetWidth + "px";
            allCategoriesWrapper.style.left = left + "px";
            allCategoriesWrapper.style.top = bottom + "px";

        }


        // A function that monitors the scrolling of the page and sets the visibility of the button
        // function positionCheckCategoriesBtnHandler() {
        //     let scrollPosition = window.scrollY;

        //     if (scrollPosition > 0) {
        //         svgElement.style.display = 'block';
        //     } else {
        //         svgElement.style.display = 'none';
        //     }
        // }


        function positionCheckCategoriesBtnHandler() {
    let scrollPosition = window.scrollY;
    let windowHeight = window.innerHeight;

    // Визначте точку, на якій кнопка повинна з'явитися (наприклад, половину висоти вікна)
    let triggerPoint = windowHeight / 2;

    if (scrollPosition > triggerPoint) {
        svgElement.style.display = 'block';
    } else {
        svgElement.style.display = 'none';
    }
}

// Викликайте функцію при прокручуванні сторінки
window.addEventListener('scroll', positionCheckCategoriesBtnHandler);











        function listenAndPosition(element, offset) {
            element.addEventListener('click', addPositioningClickListener(element, offset));
        }
            listenAndPosition(svgElement, 65);
            listenAndPosition(categoriesBtn, 55);

        function loadParentCategories() {
            $.ajax({
                type: "GET",
                url: '{{route('categories.load')}}',
                dataType: 'json',
                beforeSend: loadParentCategoriesBeforeSend,
                success: loadParentCategoriesSuccess,
                error: loadParentCategoriesError,
                complete: loadParentCategoriesComplete,

            })
        }

        function loadParentCategoriesBeforeSend() {
            parentSpinner.classList.remove('hidden')
        }

        function loadParentCategoriesSuccess(data, status) {
            console.log('Success');
            // console.log(data);
            // console.log(status);
            createAndAppendParentList(data);
        }

        function loadParentCategoriesError(data, status) {
            console.log('Error');
            // console.log(data);
            // console.log(status);
        }

        function loadParentCategoriesComplete(data, status) {
            console.log('Complete');
            // console.log(data);
            // console.log(status);
            parentSpinner.classList.add('hidden')


        }

        function createAndAppendParentList(categories) {
            let list = document.createElement('ul');
            list.classList.add('parent-category-list', 'parent-loaded', 'categories-list', 'overflow-x-hidden', 'h-full');
            categoriesWrapper.append(list);

            $.each(categories, function (index, category) {
                var name = category.name;
                var id = category.id;
                var slug = category.slug;
                var image = category.image;
                var child_count = category.count;

                // Create the <li> element
                var listItem = document.createElement('li');
                listItem.classList.add('border-b');
                listItem.dataset.id = id; // assuming "id" is the property that holds the category's ID

                // Append the <li> element to the parent <ul> list
                list.appendChild(listItem);

                // Create the <button> element
                var buttonElement = document.createElement('button');
                buttonElement.classList.add('text-left', 'outline-none', 'focus:outline-none', 'w-full');
                listItem.appendChild(buttonElement);

                // Create the <div> element inside the button
                var divElement = document.createElement('div');
                divElement.classList.add('primary-bg-hover');
                buttonElement.appendChild(divElement);

                // Create the <a> element inside the div
                var anchorElement = document.createElement('a');
                anchorElement.classList.add('title-font', 'font-medium', 'text-sm');
                anchorElement.href = "{{route('site.productSearch')}}?categories=" + slug;
                divElement.appendChild(anchorElement);

                // Create the new <div> element
                var additionalDivElement = document.createElement('div');
                additionalDivElement.classList.add('flex', 'items-center', 'justify-between', 'w-full', 'categories-menu', 'h-12', 'pr-5', 'pl-4');
                anchorElement.appendChild(additionalDivElement);

                var innerDivElement = document.createElement('div');
                innerDivElement.classList.add('flex', 'justify-center', 'items-center', 'h-5', 'w-5');
                additionalDivElement.appendChild(innerDivElement);

                // Create the <img> element inside the inner div
                var imgElement = document.createElement('img');
                imgElement.classList.add('h-full', 'neg-transition-scale');
                imgElement.src = image; // Replace with the actual function to get the file URL
                {{--imgElement.alt = "{{ __('Image') }}";--}}
                innerDivElement.appendChild(imgElement);

                // Create the <span> element inside the additional div
                var spanElement = document.createElement('span');
                spanElement.classList.add('text-sm', 'cursor-pointer', 'text-one', 'pr-3');
                spanElement.textContent = name; // Replace with the actual function to trim words
                additionalDivElement.appendChild(spanElement);

                if (child_count > 0) {
                    var child_button = document.createElement('span');
                    child_button.classList.add('child-category-arrow');

                    var svgElement = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    svgElement.classList.add('fill-current', 'h-4', 'w-4');
                    svgElement.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
                    svgElement.setAttribute('viewBox', '0 0 20 20');
                    child_button.appendChild(svgElement);

                    // Create the <path> element inside the svg
                    var pathElement = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    pathElement.setAttribute('d', 'M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z');
                    svgElement.appendChild(pathElement);


                    additionalDivElement.append(child_button);
                }

            })
        }


        // Выбираем все элементы <li> с классом "border-b"
        $(document).on('mouseenter', '.parent-category-list > li.border-b', function () {
            var parent_id = $(this).data('id');
            var childCategoriesUL = $(document).find('ul.categories-child-list[data-parent-category=' + parent_id + ']');
            if (childCategoriesUL.length === 0) {
                loadChildCategories(parent_id);
            }
            $(document).find('ul.categories-child-list').addClass('hidden');
            childCategoriesUL.removeClass('hidden');


        })


        function loadChildCategories(parent_id) {
            $.ajax({
                type: "GET",
                url: '{{route('categories.load')}}/' + parent_id,
                dataType: 'json',
                beforeSend: loadChildCategoriesBeforeSend,
                success: loadChildCategoriesSuccess,
                error: loadChildCategoriesError,
                complete: loadChildCategoriesComplete,

            })
        }

        function loadChildCategoriesBeforeSend() {
            childSpinner.classList.remove('hidden')
        }

        function loadChildCategoriesSuccess(data, status) {
            console.log('Success');

            $.each(data, function (index, category) {
                var name = category.name;
                var parent_id = category.parent_id;
                var slug = category.slug;
                var image = category.image;
                var child = category.child;
                var ul = $('<ul>', {
                    'class': 'categories-list categories-child-list -mb-4 ',
                    'data-parent-category': parent_id,
                });


                var li = $('<li>', {
                    'class': 'text-black-10 w-max text-left',
                }).appendTo(ul);


                var btn = $('<button>', {
                    'class': 'w-full category-hover flex items-center outline-none focus:outline-none px-2 text-left',
                }).appendTo(li);

                var ul_child = $('<ul>', {
                    'class': 'categories-list categories-nested-list  overflow-hidden categories-child-height ',
                }).appendTo(li);

                var btn_div = $('<div>', {
                    'class': 'w-max flex-shrink-0 md:mx-0 mx-auto text-center py-2 relative md:text-left',
                }).appendTo(btn);

                var btn_a = $('<a>', {
                    'class': 'flex title-font font-medium items-center justify-center m-1 md:justify-start ml-2',
                    'href': "{{route('site.productSearch')}}?categories=" + slug,
                }).appendTo(btn_div);

                var btn_span = $('<span>', {
                    'class': 'text-md cursor-pointer text-one ml-2'
                }).text(name).appendTo(btn_a);


                $.each(child,function (index,child_category){
                    var name = child_category.name;
                    var slug = child_category.slug;

                    var li = $('<li>', {
                        'class': 'text-gray-10 w-max text-left',
                    });
                    var button = $('<button>', {
                        'class': 'w-nax category-hover flex items-center outline-none focus:outline-none px-2 text-left',
                    }).appendTo(li);

                    var div = $('<div>', {
                        'class': 'w-max  flex-shrink-0 md:mx-0 mx-auto text-center   relative md:text-left',
                    }).appendTo(button);

                    var a = $('<a>', {
                        'class': 'flex title-font font-medium items-center justify-center m-1 md:justify-start',
                        'href': "{{route('site.productSearch')}}?categories=" + slug,
                    }).appendTo(div);

                    var span = $('<span>', {
                        'class': 'text-sm cursor-pointer text-one ml-2'
                    }).text(name).appendTo(a);


                    li.appendTo(ul_child);
                })
                if(child.length > 5){
                    var show_more = $('<a>', {
                        'class': ' text-blue-600 show-more-category-list ml-5 underline text-sm cursor-pointer text-left',

                    }).text("Show more").appendTo(li);
                }


                $('#child-categories-wrapper>div').append(ul);

            });


        }

        function loadChildCategoriesError(data, status) {
            console.log('Error');
            // console.log(data);
            // console.log(status);
        }

        function loadChildCategoriesComplete(data, status) {
            console.log('Complete');
            // console.log(data);
            // console.log(status);
            childSpinner.classList.add('hidden')

        }

        $(document).on('click', '.show-more-category-list', function () {
            var textValue = $(this).text().trim();
            var parent = $(this).parent();
            var ul = parent.find('ul');
            var showMore = textValue === 'Show more';

            $(this).text(showMore ? 'Show less' : 'Show more');
            ul.toggleClass('showed', showMore);
            ul.toggleClass('categories-child-height', !showMore);
        });

        let hoverTimeout;

        $('.accordion-homepage-wrapper > div > li.border-b')
            .on('mouseenter', handleMouseEnter)
            .on('mouseleave', handleMouseLeave)
            .on('click', according_menu_handler);

        function handleMouseEnter() {
            let li = $(this);
            hoverTimeout = setTimeout(() => {
                handleCategoryInteraction(li.data('id'));
            }, 350);
        }

        function handleMouseLeave() {
            clearTimeout(hoverTimeout);
        }

        function according_menu_handler() {
            handleCategoryInteraction($(this).data('id'));
        }

        function handleCategoryInteraction(parent_id) {
            let loadedList = document.querySelector('.parent-loaded');
            if (!loadedList) {
                loadParentCategories();
            }

            var childCategoriesUL = $(`ul.categories-child-list[data-parent-category=${parent_id}]`);
            if (!childCategoriesUL.length) {
                loadChildCategories(parent_id);
            }

            $(document).find('ul.categories-child-list').addClass('hidden');
            childCategoriesUL.removeClass('hidden');
            openCategories();

            if (parent_id) {
                $('.parent-loaded').scrollTop(0);
            }
        }

    });

</script>
