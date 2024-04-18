import './bootstrap';

import { invoiceboxMinapp } from '@invoicebox/minapp-sdk';
import axios from 'axios';
import owlCarousel from 'owl.carousel';

window.getInfo = getInfo;
window.backToList = backToList;
window.createOrder = createOrder;

invoiceboxMinapp.connect();

console.log(invoiceboxMinapp);

let list = document.getElementById('lounge-list');
let formBox = document.getElementById('lounge-search');
list.style.display = 'none';
formBox.style.display = 'none';

if(import.meta.env.VITE_DEBUG === 'true'){
    var initial_data = {
        minappType: 'suborder', //suborder or order
        orderContainerId: '3c15a3d1-3da8-4ba8-87e5-2dba828299fa',
        shopId: 123,
        userEmail: 'email@example.com',
        userName: 'Иван Иванов',
        userPhone: '+71231234567'
    }
    process_connection(initial_data, ['qwe'])
}

invoiceboxMinapp.getInitialData().then((initialData) => {
    console.log(initialData);
    invoiceboxMinapp.getMetaDataValues(["arrivalAirport", "departureAirport"]).then((airportData) => {
        var searchArray = [];
        airportData.forEach((element) => {
            searchArray.push(element.iataCode)
        });
        console.log(searchArray);
        process_connection(initialData, searchArray);
    });
});


function process_connection(initial_data, searchArray = []){
    if(initial_data.minappType === 'suborder'){
        search(searchArray);
    }else if(initial_data.minappType === 'order'){
        formBox.style.display = 'block';
        let form = document.getElementById('lounge-search-form');
        form.addEventListener("submit", function(e){
            e.preventDefault();
            let searchString = document.getElementById('search-field').value;
            search([searchString]);
        });
    }
}

function search(searchArray){
    showSpinner();
    axios.get(`/api/resource`, {
        params: {
            pattern: searchArray,
            take: 20,
            skip: 0,
        }
    }).then(response => {
        //Save the response in the messages array to display on the chat view
        list.innerHTML = response.data;
        list.style.display = 'block';
        resizeWindow();
        hideSpinner();
    }, (error) => {
        invoiceboxMinapp.disconnect();
    });
}


function getInfo(code){
    showSpinner();
    axios.get(`/api/resource/${code}`).then(response => {
        //Save the response in the messages array to display on the chat view
        document.querySelector('.lounge-list').style.display = 'none';
        document.body.innerHTML += response.data;
        hideSpinner();

        $(document).ready(function(){
            $('.owl-carousel').owlCarousel({
                loop:true,
                margin:10,
                //nav:true,
                dots:true,
                autoplay:true,
                responsive:{
                    0:{
                        items:1
                    },
                    600:{
                        items:1
                    },
                    1000:{
                        items:1
                    }
                }
            });
        });

        setTimeout(function tick() {
            resizeWindow();
        }, 700);

    }, (error) => {
        invoiceboxMinapp.disconnect();
    });
}

function backToList(){
    document.querySelector('.lounge-list').style.display = 'block';
    document.querySelector('.lounge-single').remove();
}

function showSpinner(){
    document.querySelector('.loading').classList.remove('hidden');
}

function hideSpinner(){
    document.querySelector('.loading').classList.add('hidden');
}

function createOrder(resourceID, cityID){
    if(import.meta.env.VITE_DEBUG === 'true'){
        let data = {
            resourceID: resourceID,
            cityID: cityID,
            contactName: initial_data.userName,
            contactEmail: initial_data.userEmail,
            contactPhone: initial_data.userPhone,
            orderContainerId: initial_data.orderContainerId,
        };
        orderRequest(data);
    }else{
        invoiceboxMinapp.getInitialData().then((initialData) => {
            let data = {
                resourceID: resourceID,
                cityID: cityID,
                contactName: initialData.userName,
                contactEmail: initialData.userEmail,
                contactPhone: initialData.userPhone,
                orderContainerId: initialData.orderContainerId,
            };
            orderRequest(data);
        });
    }
}

function orderRequest(data){
    axios.post(`/api/order`, data).then(response => {
        console.log(response);
    }, (error) => {
        console.log(error);
    });
}

function resizeWindow(plus = 0){
    var body = document.body,
        html = document.documentElement;

    var height = Math.max( body.scrollHeight, body.offsetHeight,
        html.clientHeight, html.scrollHeight, html.offsetHeight );
    invoiceboxMinapp.onHeightChange(height + plus);
}