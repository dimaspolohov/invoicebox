import './bootstrap';

import { invoiceboxMinapp } from '@invoicebox/minapp-sdk';
import axios from 'axios';

console.log(invoiceboxMinapp)
if(import.meta.env.VITE_DEBUG === 'true'){
    var initial_data = {
        minappType: 'suborder', //suborder or order
        orderContainerId: '3c15a3d1-3da8-4ba8-87e5-2dba828299fa',
        shopId: 123,
        userEmail: 'email@example.com',
        userName: 'Иван Иванов',
        userPhone: '+71231234567'
    }
    process_connection(initial_data, 'EUN')
}
invoiceboxMinapp.getInitialData().then((initial_data) => {
    console.log(initial_data);
    let airportData = invoiceboxMinapp.getMetaDataValue(["arrivalAirport", "departureAirport"]);
    let searchString = airportData.arrivalAirport.iataCode //airportData.departureAirport.iataCode
    process_connection(initial_data, searchString);
});



function process_connection(initial_data, searchString = ''){
    if(initial_data.minappType === 'suborder'){
        document.getElementById('lounge-list').style.display = 'none';
        document.getElementById('lounge-search').style.display = 'none';
        search(searchString);
    }else if(initial_data.minappType === 'order'){
        document.getElementById('lounge-list').style.display = 'none';
        document.getElementById('lounge-search').style.display = 'block';
        let form = document.getElementById('lounge-search-form');
        form.addEventListener("submit", function(e){
            e.preventDefault();
            let searchString = document.getElementById('search-field').value;
            search(searchString);
        });
    }
}

function search(airport){
    showSpinner();
    axios.post(`/`, {
        pattern: airport,
        take: 20,
        skip: 0,
    }).then(response => {
        //Save the response in the messages array to display on the chat view
        document.getElementById('lounge-list').innerHTML = response.data;
        document.getElementById('lounge-list').style.display = 'block';
        hideSpinner()
    });
}

function showSpinner(){
    document.querySelector('.loading').classList.remove('hidden');
}

function hideSpinner(){
    document.querySelector('.loading').classList.add('hidden');;
}