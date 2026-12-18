@inject('Detect', 'App\Http\Controllers\DetectController')

@extends('layouts.default')

@section('content')

    <div class="defaultpage padd_0_135">
        <div class="htmlpageblock">

            <div class="Breadrumps">
                {!! $BreadCrumps !!}
            </div> 

            <div class="three_rows_wrapper">
				@php if (!$Detect->isMobile() && !$Detect->isTablet()) { @endphp
                <div class="left_block_content">
                    <div class="brands_list_content">
						@include('components.site.brandlist', [
							'CarsBrands' => $CarsBrands,
							'CarActions' => 'HrefBox'
						])
                    </div>
                </div>
				@php } @endphp
                <div class="center_block_content">
					
                    <div class="black_header">
						<h1>Контакты</h1>
					</div>       

                    <div class="contacts_page">
                        <div class="contacts_page_image hidemobile">
                            <img src="/img/maps_contatc2.png">
                        </div>
                        <div class="contacts_page_text">
                            <div class="contacts_item_working">Мы работаем с 10:00 до 22:00  без выходных</div>
                            <div class="contacts_item_working_text">
                                <span>Москва</span><br>
                                Нежинская дом 5 строение 1<br>
                                Первый этаж, офис 1<br>
                                метро Славянский Бульвар<br>
                                метро Минская
                            </div>
                            <div class="mess_block phone_icon">
                                <a href="tel:+74957903633" alt="Прокат автомобилей bee-cars.ru">+7 (495) 790-36-33</a>
                                <div class="phone_block">Единый многоканальный:</div>
                            </div>
                            <div class="mess_block whatsapp_icon">
                                <a href="https://wa.me/74957903633">WhatsApp</a>
                            </div>
                            <div class="mess_block telegram_icon">
                                <a href="https://t.me/beecars1">Telegram</a>
                            </div>
                            <div class="mess_block email_call">
                                <a href="mailto:info@bee-cars.ru">info@bee-cars.ru</a>
                            </div>
                        </div>  
                          
                    </div>

                    <div class="black_header">
						<h2>Доставим автомобиль по любому адресу в Москве</h2>
					</div>
                    <div class="black_text">
                        Би-карс Прокат автомобилей в Москве. Все наши офисы расположены в легкодоступных местах и очень удобны для любого клиента! Аренда авто без водителя возможна на срок от 1 суток. Взять машину напрокат вы сможете по 2 документам (паспорт и права). Аренда машины в Москве возможна так же с водителем на срок от 3 часов. При желании мы доставим авто по любому адресу в Москве, в аэропорт или на вокзал.
                    </div>

                    <div class="defbuttons_wrap padd_20_10">
                        <a href="/" class="defbuttons">Перейти к выбору авто</a>
                    </div>
                    
                    <div class="black_header">
						<h2>Реквизиты</h2>
					</div>
					
					<div class="black_text">
                        Карточка индивидуального предпринимателя
                        <div class="table_2_column">
                            <div class="table_2_column_row">
                                <div class="table_2_column_head">Наименование</div>
                                <div class="table_2_column_value">Индивидуальный предприниматель Вергазова Татьяна Александровна</div>
                            </div>
                            <div class="table_2_column_row">
                                <div class="table_2_column_head">ИНН</div>
                                <div class="table_2_column_value">502239143527</div>
                            </div>
                            <div class="table_2_column_row">
                                <div class="table_2_column_head">ОГРНИП</div>
                                <div class="table_2_column_value">326774600961977</div>
                            </div>
                            <div class="table_2_column_row">
                                <div class="table_2_column_head">Расчётный счёт</div>
                                <div class="table_2_column_value">40802810920001308366</div>
                            </div>
                            <div class="table_2_column_row">
                                <div class="table_2_column_head">Наименование банка</div>
                                <div class="table_2_column_value">ООО "Банк Точка"</div>
                            </div>
                            <div class="table_2_column_row">
                                <div class="table_2_column_head">БИК банка</div>
                                <div class="table_2_column_value">044525104</div>
                            </div>
                            <div class="table_2_column_row">
                                <div class="table_2_column_head">ИНН банка</div>
                                <div class="table_2_column_value">9721194461</div>
                            </div>
                            <div class="table_2_column_row">
                                <div class="table_2_column_head">Корреспондентский счёт</div>
                                <div class="table_2_column_value">30101810745374525104</div>
                            </div>
                            <div class="table_2_column_row">
                                <div class="table_2_column_head">Юридический адрес банка</div>
                                <div class="table_2_column_value">109044, Российская Федерация, г. Москва, вн.тер.г. муниципальный округ Южнопортовый, пер. 3-й Крутицкий, д.11, помещ. 7Н</div>
                            </div>
                        
                        </div>
                        
                    </div>
						
                </div>

                <div class="right_block_content">
                    <div class="brands_list_content">
                        @include('components.site.howorder')
                    </div>
                    <div class="brands_list_content">
                        @include('components.site.howcost')
                    </div>
                </div>

            </div>
            
           
        </div>
    
    </div>
      
@stop
