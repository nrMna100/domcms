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

export async function useGetDataForRendering(filterDataForUpdate, params) {
    try {
        const merged = { ...filterDataForUpdate, ...params };

        const requestParams = new URLSearchParams(merged);

        const response = await fetch(
            `https://domcms.leadgets.ru/api/residential_complex.apartment.items.get?${requestParams.toString()}`
        );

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
