function state_is_required_for(alpha_2_country_code) {
	var state_requiring_countries = (window.fetchify_exposed_magento_config || {}).state_requiring_countries || [];
	return state_requiring_countries.indexOf(alpha_2_country_code) !== -1;
}

function county_value_or_empty(c2a, c2a_config, county, address) {
	var active_country_alpha_2 = c2a.validCountries.find(country => country.code === c2a.activeCountry).iso_3166_1_alpha_2;
	
	if (state_is_required_for(active_country_alpha_2) || c2a_config.autocomplete.advanced.fill_optional_counties) {
		if (county) {
			return county;
		} else if (address) {
			return {
				preferred: address.province,
				code: address.province_code,
				name: address.province_name
			};
		}
	}

	return { preferred: '', code: '', name: '' };
}
