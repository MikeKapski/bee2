@inject('Detect', 'App\Http\Controllers\DetectController')

@extends('layouts.default')

@section('content')

    @php
    if (!$Detect->isMobile() && !$Detect->isTablet()) { 
        $OrderAction = "FastDesctop";

    } 
    if ($Detect->isMobile() || $Detect->isTablet()) { 
        $OrderAction = "FastDesctop";
    } 
    $isChangan = $CarInfo['PageUrl'] === '/park-avto/changan-a06r';
    @endphp

    <div class="defaultpage padd_0_135{{ $isChangan ? ' changan-detail' : '' }}">
        <div class="htmlpageblock">

            <div class="Breadrumps">
                {!! $BreadCrumps !!}
            </div> 
            
            <div class="carsingle_screen">
                <div class="carsingle_screen_left">
                    <div class="carsingle_screen_left_tiWrap">
                        <div class="carsingle_screen_left_image{{ $isChangan ? ' changan-cutout' : '' }}">
                            <img src="{{ $CarInfo['CarImage'] }}" alt="{{ $CarInfo['Name'] }}"/>
                        </div>
                        <div class="carsingle_screen_left_text">
                            {!! $CarInfo['CarText'] !!}
                        </div>
                    </div>
                </div>
                <div class="carsingle_screen_right">
                    <h1 class="carsingle_h1"><span>Аренда</span> {{ $CarInfo['Name'] }}</h1>
                    <div class="carsingle_text">
                        {!! $CarInfo['CarTextShort'] !!}
                    </div>
                    <div class="car_booking">
                        <div class="car_booking_header">Мой заказ</div>
                        <div class="car_booking_dates">
                            <div class="car_booking_dates_item">
                                <label>Дата начала</label>
                                <input class="InputOnWhiteTextaR" type="text" id="DaysCalendarStart">
                            </div>
                            <div class="car_booking_dates_item">
                                <label>Дата окончания</label>
                                <input class="InputOnWhiteTextaR" type="text" id="DaysCalendarFinish">
                            </div>
                        </div>
                        <div class="car_booking_name">
                            <label>Имя</label>
                            <input class="InputOnWhiteTextaR" id="OrderName" type="text">
                            <div class="InputOnWhiteTextaRError">Необходимо заполнить поле</div>
                        </div>
                        <div class="car_booking_phone">
                            <label>Телефон</label>
                            <input class="InputOnWhiteTextaR" id="OrderPhone" placeholder="+7 (xxx) xxx-xx-xx" type="text">
                            <div class="InputOnWhiteTextaRError">Необходимо заполнить поле</div>
                        </div>
                        <div class="car_booking_options">

                        </div>
                        <div class="car_booking_detail">
                            <div class="price_total">Итого: <span class="price_col">{{ $CarInfo['Price_1'] }}</span> &#8381; за <span class="days_col">1</span> сут.</div>
                            <div class="price_day"><span>{{ $CarInfo['Price_1'] }}</span>  &#8381; в сутки</div>
                        </div>
                        @include('components.site.bookingconsent')
                        <div class="car_booking_button">
                            <button type="button" class="YelowOrd FastOrderSingle" data-pod="2" data-carid="{{ $CarInfo['ID'] }}" disabled>Забронировать</button>
                        </div>
                    </div>
                </div>
            </div>

            @if($isChangan)
                <div class="changan-gallery">
                    <h2>Фотографии салона</h2>
                    <div class="changan-gallery-grid">
                        <figure>
                            <img src="/img/cars/changan-a06r/interior-front.jpg" alt="Передняя часть салона Changan A06R" loading="lazy">
                            <figcaption>Передняя часть салона</figcaption>
                        </figure>
                        <figure>
                            <img src="/img/cars/changan-a06r/interior-seats.jpg" alt="Задние сиденья Changan A06R" loading="lazy">
                            <figcaption>Задние сиденья</figcaption>
                        </figure>
                    </div>
                </div>
            @endif

            <div class="carsingle_screen">
                <div class="carsingle_screen_left">
                    <h2 class="yeloow_header_h2">Технические характеристики</h2>
                    @if($isChangan)
                        <div class="changan-facts">
                            @foreach([6 => 'Комплектация', 5 => 'Размеры', 4 => 'Батарея и запас хода', 1 => 'Силовая установка'] as $groupId => $title)
                                <section class="changan-fact-card">
                                    <h3>{{ $title }}</h3>
                                    <dl>
                                        @foreach($CarInfo['CarAdvantageSite'] as $advantage)
                                            @if($advantage->car_advantage->GroupID == $groupId)
                                                <div>
                                                    <dt>{{ $advantage->car_advantage->Name }}</dt>
                                                    <dd>{{ $advantage->AdvantageValue }}</dd>
                                                </div>
                                            @endif
                                        @endforeach
                                    </dl>
                                </section>
                            @endforeach
                        </div>
                    @else
                    @php if (!$Detect->isMobile() && !$Detect->isTablet()) { @endphp
                    <div class="car_advantage">
                        <div class="car_advantage_heading">
                            <div>Комплектация</div>
                            <div>Размеры</div>
                            <div>Расход топлива</div>
                            <div>Двигатель</div>
                        </div>
                        <div class="car_advantage_values">
                            <div>
                                @foreach($CarInfo['CarAdvantageSite'] as $advantage)
                                    @if($advantage->car_advantage->GroupID == 6)
                                        <div class="info-listitem-li">
											{{$advantage->car_advantage->Name}}
                                            @if(!empty($advantage->AdvantageValue)) 
												<span>{!! $advantage->AdvantageValue !!}</span>
											@endif
										</div>
                                    @endif
                                @endforeach
                            </div>
                            <div>
                                @foreach($CarInfo['CarAdvantageSite'] as $advantage)
                                    @if($advantage->car_advantage->GroupID == 5)
                                        <div class="info-listitem-li">
											{{$advantage->car_advantage->Name}}
                                            @if(!empty($advantage->AdvantageValue)) 
												<span>{!! $advantage->AdvantageValue !!}</span>
											@endif
										</div>
                                    @endif
                                @endforeach
                            </div>
                            <div>
                                @foreach($CarInfo['CarAdvantageSite'] as $advantage)
                                    @if($advantage->car_advantage->GroupID == 4)
                                        <div class="info-listitem-li">
											{{$advantage->car_advantage->Name}}
                                            @if(!empty($advantage->AdvantageValue)) 
												<span>{!! $advantage->AdvantageValue !!}</span>
											@endif
										</div>
                                    @endif
                                @endforeach
                            </div>
                            <div>
                                @foreach($CarInfo['CarAdvantageSite'] as $advantage)
                                    @if($advantage->car_advantage->GroupID == 1)
                                        <div class="info-listitem-li">
											{{$advantage->car_advantage->Name}}
                                            @if(!empty($advantage->AdvantageValue)) 
												<span>{!! $advantage->AdvantageValue !!}</span>
											@endif
										</div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @php } @endphp

                    @php if ($Detect->isMobile() || $Detect->isTablet()) { @endphp
                    <div class="car_advantage">
                        <div class="car_advantage_heading">
                            <div>Комплектация</div>
                        </div>
                        <div class="car_advantage_values">
                            <div>
                                @foreach($CarInfo['CarAdvantageSite'] as $advantage)
                                    @if($advantage->car_advantage->GroupID == 6)
                                        <div class="info-listitem-li">
											{{$advantage->car_advantage->Name}}
                                            @if(!empty($advantage->AdvantageValue)) 
												<span>{!! $advantage->AdvantageValue !!}</span>
											@endif
										</div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="car_advantage_heading">
                            <div>Размеры</div>
                        </div>
                        <div class="car_advantage_values">
                            <div>
                                 @foreach($CarInfo['CarAdvantageSite'] as $advantage)
                                    @if($advantage->car_advantage->GroupID == 5)
                                        <div class="info-listitem-li">
											{{$advantage->car_advantage->Name}}
                                            @if(!empty($advantage->AdvantageValue)) 
												<span>{!! $advantage->AdvantageValue !!}</span>
											@endif
										</div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="car_advantage_heading">
                            <div>Расход топлива</div>
                        </div>
                        <div class="car_advantage_values">
                            <div>
                                @foreach($CarInfo['CarAdvantageSite'] as $advantage)
                                    @if($advantage->car_advantage->GroupID == 4)
                                        <div class="info-listitem-li">
											{{$advantage->car_advantage->Name}}
                                            @if(!empty($advantage->AdvantageValue)) 
												<span>{!! $advantage->AdvantageValue !!}</span>
											@endif
										</div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="car_advantage_heading">
                            <div>Двигатель</div>
                        </div>
                        <div class="car_advantage_values">
                            <div>
                                @foreach($CarInfo['CarAdvantageSite'] as $advantage)
                                    @if($advantage->car_advantage->GroupID == 1)
                                        <div class="info-listitem-li">
											{{$advantage->car_advantage->Name}}
                                            @if(!empty($advantage->AdvantageValue)) 
												<span>{!! $advantage->AdvantageValue !!}</span>
											@endif
										</div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @php } @endphp
                    @endif
                
                </div>
                <div class="carsingle_screen_right">
                    <div class="tabs_mini_wrapper">
                        <div class="tabs_btn_container">
                            <button class="button live" data-id="tab1">Стоимость аренды</button>
                            <button class="button" data-id="tab2">Условия аренды</button>
                        </div>
                        <div class="tabs-content">
                            <div class="content live" id="tab1">
                                <div class="car_prices">
                                    <div class="car_day">
                                        <div class="car_day_head">1-2 дня</div>
                                        <div class="car_day_kmlimit">250 км. пробега включено</div>
                                        <div class="car_day_price">{{ $CarInfo['Price_1'] }} &#8381;</div>
                                    </div>
                                    <div class="car_day">
                                        <div class="car_day_head">+5 дней</div>
                                        <div class="car_day_kmlimit">1250 км. пробега включено</div>
                                        <div class="car_day_price">{{ $CarInfo['Price_2'] }} &#8381;</div>
                                    </div>
                                    <div class="car_day">
                                        <div class="car_day_head">+10 дней</div>
                                        <div class="car_day_kmlimit">2500 км. пробега включено</div>
                                        <div class="car_day_price">{{ $CarInfo['Price_3'] }} &#8381;</div>
                                    </div>
                                    <div class="car_day">
                                        <div class="car_day_head">+30 дней</div>
                                        <div class="car_day_kmlimit">7500 км. пробега включено</div>
                                        <div class="car_day_price">{{ $CarInfo['Price_4'] }} &#8381;</div>
                                    </div>
                                </div>
                            </div>
                            <div class="content" id="tab2">
                                <div class="how_order_text">
                                    <p>Минимальный возраст — 23 года</p>
                                    <p>Водительский стаж — не менее 3 лет</p>
                                    <p>Наличие постоянной регистрации</p>

                                    <p>Чтобы заказать автомобиль позвоните по телефону <a href="tel:+74957903633" alt="Перезвоните мне, прокат автомобилей bee-cars.ru">+7 (495) 790-36-33</a>
                                    или оформите заявку на сайте. Наши менеджеры с радостью ответят на все интересующие вас вопросы</p>

                                    <div class="defbuttons_wrap padd_20_0">
                                        <a href="/o-kompanii" class="defbuttons">Подробнее</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carsingle_screen">
                <div class="carsingle_screen_full">
                    <h2 class="yeloow_header_h2">Похожие предложения</h2>
                    <div class="similar_wrap">
                    @isset($CarInfo['Similar'])
                        @foreach ($CarInfo['Similar'] as $car)
                        <div class="main-car-card">
                                <div class="main-car-card-content">
                                    <div class="row-100 FastIMage">
                                        <div id="Lazy_Car_{{ $car['ID'] }}" class="LazyUpload" data-car="{{ $car['ID'] }}" data-src="{{ $car['CarImage'] }}" data-href="{{ $car['PageUrl'] }}">
                                            <img src="/img/car_sl.png" >
                                        </div>
                                    </div>

                                    <div class="row-100">
                                        <h2><a href="{{ $car['PageUrl'] }}">{{ $car['Name'] }}</a></h2>
                                    </div>
                                    <div id="CarDays_{{ $car['ID'] }}" class="main-cars-days" data-carid="{{ $car['ID'] }}">
                                        <div class="button-days-cols">Количество дней от:</div>
                                        <ul>
                                            <li data-price-value="{{ $car['Price_1'] }}">1</li>
                                            <li data-price-value="{{ $car['Price_2'] }}">5</li>
                                            <li data-price-value="{{ $car['Price_3'] }}">10</li>
                                            <li class="active-car-card" data-price-value="{{ $car['Price_4'] }}">30</li>
                                        </ul>
                                    </div>
                                    <div class="row-100 main-car-card-order-price">
                                        <div id="CarPrice_{{ $car['ID'] }}" class="button-fast-order-price">
                                            от <span>{{ $car['Price_4'] }} &#8381;</span> в сутки
                                        </div>
                                    </div>
                                    <div class="row-100 main-car-card-order-but">
                                        <div class="button-fast-order-but {{ $OrderAction }}" data-carid="{{ $car['ID'] }}" data-href="{{ $car['PageUrl'] }}">
                                            Заказать в 1 клик
                                        </div>
                                    </div>
                                </div>
                        </div>
                        @endforeach
                    @endisset
                    </div>
                </div>
            </div>
        
        </div>
    
    </div>
      
@stop
