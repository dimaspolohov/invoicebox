import './bootstrap';

import { invoiceboxMinapp } from '@invoicebox/minapp-sdk';
import axios from 'axios';
import React from 'react';
import ReactDOM from 'react-dom';
import owlCarousel from 'owl.carousel';
import SkeletonLoader from "../components/SkeletonLoader.jsx";

ReactDOM.render(
    React.createElement(SkeletonLoader, null, null),
    document.getElementById('loader')
);

window.getInfo = getInfo;
window.backToList = backToList;
window.createOrder = createOrder;

invoiceboxMinapp.connect();

let list = document.getElementById('lounge-list');
let title = document.getElementById('lounge-title');
let formBox = document.getElementById('lounge-search');
list.style.display = 'none';
title.style.display = 'none';
formBox.style.display = 'none';

let debug = false;
if (import.meta.env.VITE_DEBUG === 'true') {
    debug = true;
}

console.log(invoiceboxMinapp);

if (debug) {
    var initial_data, metaData;
    const miniappType = 'suborder';//suborder or order
    if (miniappType === 'order') {
        initial_data = {
            minappType: miniappType,
            shopId: 123,
            userEmail: 'email@example.com',
            userName: 'Иван Иванов',
            userPhone: '+71231234567'
        }
        metaData = {}
    } else {
        initial_data = {
            minappType: miniappType,
            orderContainerId: '8953450a-9f49-42bd-a2c1-69876a3c42c6',
            shopId: 123,
            userEmail: 'email@example.com',
            userName: 'Иван Иванов',
            userPhone: '+71231234567'
        }
        metaData = {
            flightNumber: 'UT123',
            underName: 'Ivanov Ivan',
            departureTime: '2024-05-25T01:00:00+00:00',
            arrivalTime: '2024-05-25T03:00:00+00:00',
            departureAirport: 'DME',
            arrivalAirport: 'SVX',
        }
    }
    process_connection(initial_data, metaData)
}

invoiceboxMinapp.getInitialData().then((initialData) => {
    let data = {
        departureAirport: '',
        arrivalAirport: '',
    };
    invoiceboxMinapp.getMetaDataValues(["arrivalAirport", "departureAirport"]).then((airportData) => {
        airportData.forEach((element, index) => {
            if (element['@type'] === 'Airport' && index === 0) {
                data.arrivalAirport = element.iataCode;
            }

            if (element['@type'] === 'Airport' && index === 1) {
                data.departureAirport = element.iataCode;
            }
        });
        invoiceboxMinapp.getMetaDataValues(["flightDirection"]).then((flightDirection) => {
            process_connection(initialData, data, flightDirection[0]);
        });
    });
});


function process_connection(initial_data, data = {}, flightDirection = 'Domestic')
{
    console.log(initial_data);
    console.log(data);
    if (initial_data.minappType === 'suborder') {
        search(data, flightDirection);
    } else if (initial_data.minappType === 'order') {
        formBox.style.display = 'block';
        let form = document.getElementById('lounge-search-form');
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            let searchString = document.getElementById('search-field').value;
            search(data, flightDirection);
        });
    }
}

function search(data, flightDirection)
{
    showSpinner();
    axios.get('/api/resource', {
        params: {
            departureAirport: data.departureAirport,
            arrivalAirport: data.arrivalAirport,
            flightDirection: flightDirection,
            take: 30,
            skip: 0,
        }
    }).then(response => {
        //Save the response in the messages array to display on the chat view
        list.innerHTML = response.data;
        list.style.display = 'block';
        title.style.display = 'block';
        resizeWindow();
        hideSpinner();
    }, (error) => {
        hideSpinner();
        invoiceboxMinapp.onError(error.response.data.message);
        invoiceboxMinapp.onUnavailable();
        invoiceboxMinapp.disconnect();
    });
}


async function getInfo(code, resourceID, resourceAirportCode)
{
    document.querySelector('.lounge-list').style.display = 'none';
    showSpinner();
    const orderData = await getOrderData(resourceID, resourceAirportCode);

    axios.get('/api/resource/' + code,{
        params: orderData
    }).then(response => {
        //Save the response in the messages array to display on the chat view
        document.body.innerHTML += response.data;
        hideSpinner();

        $(document).ready(function () {
            $('.owl-carousel').owlCarousel({
                loop:true,
                margin:10,
                //nav:true,
                dots:true,
                autoplay:true,
                items: 1,
            });

            let lsp = document.querySelector('.lounge-single__photo');
            let lsl = document.querySelector('.lounge-single__list');

            const setListHeight = () => {
                if (window.innerWidth >= 576 && lsp && lsl) {
                    let lspHeight = lsp.clientHeight;
                    console.log('lspHeight', lspHeight);
                    lsl.style.maxHeight = lspHeight + 'px';
                } else {
                    lsl.removeAttribute('style');
                }
            }

            setListHeight();
            window.addEventListener('resize', setListHeight);

            let content = document.getElementById('content');
            let toggleButton = document.getElementById('toggleButton');

            if (content.scrollHeight <= 80) {
                toggleButton.style.display = 'none';
            }

            toggleButton.addEventListener('click', function () {
                let content = document.getElementById('content');
                if (content.classList.contains('collapsed-content')) {
                    content.classList.remove('collapsed-content');
                    content.classList.add('expanded-content');
                    this.textContent = 'Свернуть текст';
                } else {
                    content.classList.remove('expanded-content');
                    content.classList.add('collapsed-content');
                    this.textContent = 'Показать полностью';
                }

                setTimeout(() => {
                    resizeWindow(document.querySelector('.lounge-single').clientHeight + 16);
                }, 500);
            });
        });

        setTimeout(function () {
            resizeWindow(document.querySelector('.lounge-single').clientHeight + 16);
        }, 700);

    }, (error) => {
        hideSpinner();
        document.querySelector('.lounge-list').style.display = 'block';
        invoiceboxMinapp.onError(error.response.data.message);
        invoiceboxMinapp.onUnavailable();
        invoiceboxMinapp.disconnect();
    }).finally(() => {
        if (document.querySelector('.lounge-single')) {
            resizeWindow(document.querySelector('.lounge-single').clientHeight + 16);
        }
    });
}

function backToList()
{
    document.querySelector('.lounge-list').style.display = 'block';
    document.querySelector('.lounge-single').remove();
    resizeWindow(document.querySelector('.lounge-list').clientHeight + 16);
}

function showSpinner()
{
    document.querySelector('.loading').classList.remove('hidden');
}

function hideSpinner()
{
    document.querySelector('.loading').classList.add('hidden');
}

async function getOrderData(resourceID, resourceAirportCode)
{
    var data;

    if (debug) {
        data = {
            resourceID: resourceID,
            resourceAirport: resourceAirportCode,
            contactName: initial_data.userName,
            contactEmail: initial_data.userEmail,
            contactPhone: initial_data.userPhone,
            orderContainerId: initial_data.orderContainerId,
            flightNumber: metaData.flightNumber,
            underName: metaData.underName,
            departureTime: metaData.departureTime,
            arrivalTime: metaData.arrivalTime,
            departureAirport: metaData.departureAirport,
            arrivalAirport: metaData.arrivalAirport,
        };

        return data;
    } else {
        const initialData = await invoiceboxMinapp.getInitialData();
        const underData = await invoiceboxMinapp.getMetaDataValues(["underName"]);
        const airportData =  await invoiceboxMinapp.getMetaDataValues(["arrivalAirport", "departureAirport"]);
        const flightData = await invoiceboxMinapp.getMetaDataValues(["flightNumber", "departureTime", "arrivalTime"]);

        let data = {
            resourceID: resourceID,
            resourceAirport: resourceAirportCode,
            contactName: initialData.userName,
            contactEmail: initialData.userEmail,
            contactPhone: initialData.userPhone,
            orderContainerId: initialData.orderContainerId,
            underName: '',
            flightNumber: '',
            departureAirport: '',
            departureTime: '',
            arrivalAirport: '',
            arrivalTime: '',
        };

        airportData.forEach((element, index) => {
            if (element['@type'] === 'Airport' && index === 0) {
                data.arrivalAirport = element.iataCode;
            }

            if (element['@type'] === 'Airport' && index === 1) {
                data.departureAirport = element.iataCode;
            }
        });

        underData.forEach((element, index) => {
            if (element['@type'] === 'Person') {
                data.underName = element.name;
            }
        });

        flightData.forEach((element, index) => {
            if (index === 0) {
                data.flightNumber = element;
            }

            if (index === 1) {
                data.departureTime = element;
            }

            if (index === 2) {
                data.arrivalTime = element;
            }
        });

        return data;
    }
}

async function createOrder(resourceID, resourceAirportCode)
{
    const errorBoxSelector = document.querySelector('.resource-error');
    if (errorBoxSelector) {
        errorBoxSelector.remove();
    }
    showSpinner();
    const orderData = await getOrderData(resourceID, resourceAirportCode);
    orderRequest(orderData);
}

function orderRequest(data)
{
    axios.post('/api/order', data).then(response => {
        hideSpinner();
        if (response.data.url) {
            if (debug) {
                window.location.href = response.data.url;
            } else {
                invoiceboxMinapp.onDone(response.data.url);
            }
        }
    }, (error) => {
        hideSpinner();
        let errorBox = '<span class = "resource-error">' + error.response.data.message + '</span>';
        document.querySelector('.lounge-submit_buttons').insertAdjacentHTML('beforebegin', errorBox);
        resizeWindow();
    });
}

function resizeWindow(height = null)
{
    setTimeout(function () {
        if (!height) {
            var body = document.body,
                html = document.documentElement;

            var height_my = Math.max(
                body.scrollHeight,
                body.offsetHeight,
                html.clientHeight,
                html.scrollHeight,
                html.offsetHeight
            );
            invoiceboxMinapp.onHeightChange(height_my);
        } else {
            invoiceboxMinapp.onHeightChange(height);
        }
    }, 20);
}
