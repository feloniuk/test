onmessage = function (e) {
    if (e.data && Array.isArray(e.data.ids)) {
        // Если передан массив ids, загрузите подкатегории для каждой категории
        loadSubcategories(e.data.ids);
    } else {
        // В противном случае просто загрузите категории
        loadCategories();
    }
};

const result = {
    categories: null,
    subcategories: null,
    index: null,
    method: null,
}

function loadCategories() {
    console.log('worker');
    fetch('/categories/load')
        .then(response => {
            if (!response.ok) {
                throw new Error("HTTP error " + response.status);
            }
            return response.json();
        })
        .then(data => {
            if (isValidData(data)) {
                result.method = 'category'
                result.categories = data
                postMessage(result);
            } else {
                console.error("Invalid data received:", data);
                postMessage(null);
            }
        });
}

function loadSubcategories(ids) {
    console.log('sub-worker id');
    ids.forEach(id => {
        fetch(`/categories/load/${id}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error("HTTP error " + response.status);
                }
                return response.json();
            })
            .then(data => {
                result.method = 'subcategory'
                result.categories.forEach((category, index) => {
                    if (data[0].parent_id === category.id) {
                        category.child = data;
                        result.index = index;
                    }
                })
                result.subcategories = data
                postMessage(result);
            });
    });
}

function isValidData(data) {
    if (!Array.isArray(data)) return false;

    for (let item of data) {
        if (typeof item !== 'object') return false;
        if (!item.hasOwnProperty('id') || typeof item.id !== 'number') return false;
        if (!item.hasOwnProperty('name') || typeof item.name !== 'string') return false;
        if (!item.hasOwnProperty('slug') || typeof item.slug !== 'string') return false;
        if (!item.hasOwnProperty('image') || typeof item.image !== 'string') return false;
        if (!item.hasOwnProperty('count') || typeof item.count !== 'boolean') return false;
    }

    return true;
}
