import { ref, type Ref } from 'vue';

export default class FlatsFilter {
    public limit: number;
    public type: string;
    public sort: string;
    public residentialComplexId: string;
    public allFlatsInResidentialComplexResponse: Ref<Object | null>;
    public isLoading: Ref<Boolean>;
    public allBuildings: Object | null | undefined;
    public noFlatsInResidentialComplex: boolean | undefined;

    constructor() {
        this.limit = 9;
        this.type = 'apartment';
        this.sort = 'room_count';
        this.residentialComplexId = '9dfb5a79-bcf3-4cc0-a99c-3080fcd2b876';
        this.allFlatsInResidentialComplexResponse = ref(null);
        this.isLoading = ref(true);

        this.init();
    }

    async init() {
        try {
            this.allFlatsInResidentialComplexResponse.value =
                await this.getFlatsInResidentialComplex({
                    limit: this.limit,
                    type: this.type,
                    sort: this.sort,
                });

            this.isLoading.value = false;

            if (!this.allFlatsInResidentialComplexResponse.value) {
                return;
            }

            this.noFlatsInResidentialComplex =
                this.allFlatsInResidentialComplexResponse.value?.apartments?.items?.length === 0;

            if (this.noFlatsInResidentialComplex) {
                return;
            }

            this.allBuildings =
                this.allFlatsInResidentialComplexResponse.value?.apartments?.filters?.buildings;
        } catch (error) {
            console.error('An error occurred during initialization:', error);
        }
    }

    formGetAllFlatsInResidentialComplexRequest(extraRequestParams) {
        const requestParams = new URLSearchParams(extraRequestParams);

        if (this.residentialComplexId) {
            requestParams.set('id', this.residentialComplexId);
        }

        return `https://domcms.leadgets.ru/api/residential_complex.apartment.items.get?${requestParams.toString()}`;
    }
    async getFlatsInResidentialComplex($requestParams) {
        try {
            const response = await fetch(
                this.formGetAllFlatsInResidentialComplexRequest($requestParams)
            );
            const parsedResponse = await response.json();

            if (!response.ok) {
                throw new Error(parsedResponse.message);
            }

            return parsedResponse;
        } catch (error) {
            console.error('Failed to fetch:', error);
            this.isLoading.value = false; // Also set to false on error
            return null; // Return null to indicate failure
        }
    }
}
