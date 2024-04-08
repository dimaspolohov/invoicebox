import './bootstrap';

import { invoiceboxMinapp } from '@invoicebox/minapp-sdk';
import axios from 'axios';

console.log(import.meta.env)
if(import.meta.env.VITE_DEBUG === 'true'){
    var initial_data = {
        minappType: 'order', //suborder or order
        orderContainerId: '3c15a3d1-3da8-4ba8-87e5-2dba828299fa',
        shopId: 123,
        userEmail: 'email@example.com',
        userName: 'Иван Иванов',
        userPhone: '+71231234567'
    }
    process_connection(initial_data)
}else {
    invoiceboxMinapp.getInitialData().then((initial_data) => {
        console.log(initial_data);
        process_connection(initial_data);
    });

    /*invoiceboxMinapp
        .matchSomeMetaData("iataCode", ["SU", "LED"])
        .then((isMatch) => {
            if (isMatch) {
                // do something
            }
        });*/
}

function process_connection(initial_data){
    if(initial_data.minappType === 'suborder'){
        document.getElementById('lounge-list').style.display = 'block';
        document.getElementById('lounge-search').style.display = 'none';

        //search(airport);
    }else if(initial_data.minappType === 'order'){
        document.getElementById('lounge-list').style.display = 'none';
        document.getElementById('lounge-search').style.display = 'block';
        let form = document.getElementById('lounge-search-form');
        form.addEventListener("submit", function(e){
            e.preventDefault();
            let airport = document.getElementById('search-field').value;
            search(airport);
        });
    }
}

function search(airport){
    axios.post(`/`).then(response => {
        //Save the response in the messages array to display on the chat view
        document.getElementById('lounge-list').innerHTML = response.data;
        document.getElementById('lounge-list').style.display = 'block';
    });
}