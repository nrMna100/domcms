export async function useGetFlatsInResidentialComplex(requestParams, residentialComplexId) {
    function formGetAllFlatsInResidentialComplexRequest(extraRequestParams) {
        const requestParams = new URLSearchParams(extraRequestParams);

        if (residentialComplexId) {
            requestParams.set('id', residentialComplexId);
        }

        return `https://domcms.leadgets.ru/api/residential_complex.apartment.items.get?${requestParams.toString()}`;
    }

    try {
        const response = await fetch(formGetAllFlatsInResidentialComplexRequest(requestParams));
        const parsedResponse = await response.json();

        if (!response.ok) {
            throw new Error(parsedResponse.message);
        }

        return parsedResponse;
    } catch (error) {
        console.error('Failed to fetch:', error);
        return null; // Return null to indicate failure
    }
}

export async function useGetDataForRendering(body, action) {
    try {
        const response = await fetch(`dasdasdasds`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(body),
        });

        const parsedResponse = await response.json();

        if (!response.ok) {
            throw new Error(parsedResponse.data);
        }

        return parsedResponse;
    } catch (error) {
        console.error('Failed to fetch:', error);
        return null; // Return null to indicate failure
    }
}

export const fetchCatalogData = async (resetPage = false) => {
    if (resetPage) {
        localFilters.value.page = 1;
    } else {
        localFilters.value.page += 1;
    }

    showLoader.value = true;

    setTimeout(async () => {
        try {
            const response = await axios.post('/api/catalog', localFilters.value);
            const productsData = response.data.products;

            if (resetPage) {
                localProducts.value = productsData?.data || [];
            } else {
                localProducts.value.push(...(productsData?.data || []));
            }

            loadingMore.value = localFilters.value.page !== response.data?.products.last_page;
            showLoader.value = false;
        } catch (error) {
            showLoader.value = false;
            console.error('Error fetching catalog data:', error);
        }
    }, 500);
};
