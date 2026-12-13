@extends('layouts.app')
@section('title', 'Criar alerta de passagem')
@section('content')
    <h1>Alerta de passagens aéreas</h1>
    <p class="sub">Diga a rota, o período e quanto quer pagar. Avisamos por e-mail quando o preço chegar perto.</p>

    <form class="card" method="POST" action="{{ route('alerts.store') }}">
        @csrf
        <div class="row">
            <div class="airport-picker" data-airport-picker>
                <label for="origin">Origem (código IATA)</label>
                <input id="origin" name="origin" placeholder="Digite cidade ou aeroporto" value="{{ old('origin') }}" autocomplete="off" role="combobox" aria-autocomplete="list" aria-controls="origin-airports" aria-expanded="false" required>
                <div id="origin-airports" class="airport-suggestions" role="listbox" aria-label="Sugestões de aeroportos para origem" hidden></div>
                @error('origin')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="airport-picker" data-airport-picker>
                <label for="destination">Destino (código IATA)</label>
                <input id="destination" name="destination" placeholder="Digite cidade ou aeroporto" value="{{ old('destination') }}" autocomplete="off" role="combobox" aria-autocomplete="list" aria-controls="destination-airports" aria-expanded="false" required>
                <div id="destination-airports" class="airport-suggestions" role="listbox" aria-label="Sugestões de aeroportos para destino" hidden></div>
                @error('destination')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="hint">Digite uma cidade, aeroporto ou código IATA e selecione uma opção da lista.</div>

        <div class="row">
            <div>
                <label for="date_from">Ida a partir de</label>
                <input id="date_from" type="date" name="date_from" value="{{ old('date_from') }}" min="{{ now()->toDateString() }}" required>
                @error('date_from')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="date_to">Ida até</label>
                <input id="date_to" type="date" name="date_to" value="{{ old('date_to') }}" min="{{ now()->toDateString() }}" required>
                @error('date_to')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>

        <label for="target_price">Valor que você quer pagar (R$)</label>
        <input id="target_price" name="target_price" inputmode="decimal" placeholder="1500,00" value="{{ old('target_price') }}" required>
        @error('target_price')<div class="error">{{ $message }}</div>@enderror

        <label for="email">Seu e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email')<div class="error">{{ $message }}</div>@enderror

        <button type="submit">Criar alerta</button>
    </form>

    <script>
        const airports = [
            { code: 'GRU', city: 'São Paulo', name: 'Guarulhos' },
            { code: 'CGH', city: 'São Paulo', name: 'Congonhas' },
            { code: 'VCP', city: 'Campinas', name: 'Viracopos' },
            { code: 'GIG', city: 'Rio de Janeiro', name: 'Galeão' },
            { code: 'SDU', city: 'Rio de Janeiro', name: 'Santos Dumont' },
            { code: 'BSB', city: 'Brasília', name: 'Aeroporto Internacional de Brasília' },
            { code: 'CNF', city: 'Belo Horizonte', name: 'Confins' },
            { code: 'SSA', city: 'Salvador', name: 'Deputado Luís Eduardo Magalhães' },
            { code: 'REC', city: 'Recife', name: 'Guararapes' },
            { code: 'FOR', city: 'Fortaleza', name: 'Pinto Martins' },
            { code: 'POA', city: 'Porto Alegre', name: 'Salgado Filho' },
            { code: 'CWB', city: 'Curitiba', name: 'Afonso Pena' },
            { code: 'FLN', city: 'Florianópolis', name: 'Hercílio Luz' },
            { code: 'BEL', city: 'Belém', name: 'Val-de-Cans' },
            { code: 'MAO', city: 'Manaus', name: 'Eduardo Gomes' },
            { code: 'NAT', city: 'Natal', name: 'Governador Aluízio Alves' },
            { code: 'MCZ', city: 'Maceió', name: 'Zumbi dos Palmares' },
            { code: 'VIX', city: 'Vitória', name: 'Eurico de Aguiar Salles' },
            { code: 'GYN', city: 'Goiânia', name: 'Santa Genoveva' },
            { code: 'IGU', city: 'Foz do Iguaçu', name: 'Cataratas' },
            { code: 'LIS', city: 'Lisboa', name: 'Humberto Delgado', country: 'Portugal' },
            { code: 'OPO', city: 'Porto', name: 'Francisco Sá Carneiro', country: 'Portugal' },
            { code: 'EZE', city: 'Buenos Aires', name: 'Ministro Pistarini', country: 'Argentina' },
            { code: 'SCL', city: 'Santiago', name: 'Arturo Merino Benítez', country: 'Chile' },
            { code: 'MIA', city: 'Miami', name: 'Miami International Airport', country: 'Estados Unidos' },
            { code: 'JFK', city: 'Nova York', name: 'John F. Kennedy', country: 'Estados Unidos' },
            { code: 'MCO', city: 'Orlando', name: 'Orlando International Airport', country: 'Estados Unidos' },
            { code: 'LHR', city: 'Londres', name: 'Heathrow', country: 'Reino Unido' },
            { code: 'CDG', city: 'Paris', name: 'Charles de Gaulle', country: 'França' },
            { code: 'MAD', city: 'Madrid', name: 'Adolfo Suárez Madrid-Barajas', country: 'Espanha' },
            { code: 'FCO', city: 'Roma', name: 'Leonardo da Vinci–Fiumicino', country: 'Itália' },
            { code: 'PTY', city: 'Cidade do Panamá', name: 'Tocumen', country: 'Panamá' },
            { code: 'BOG', city: 'Bogotá', name: 'El Dorado', country: 'Colômbia' },
            { code: 'LIM', city: 'Lima', name: 'Jorge Chávez', country: 'Peru' },
            { code: 'MEX', city: 'Cidade do México', name: 'Benito Juárez', country: 'México' },
            { code: 'CUN', city: 'Cancún', name: 'Cancún International Airport', country: 'México' },
            { code: 'YYZ', city: 'Toronto', name: 'Pearson', country: 'Canadá' },
            { code: 'YVR', city: 'Vancouver', name: 'Vancouver International Airport', country: 'Canadá' },
            { code: 'ATL', city: 'Atlanta', name: 'Hartsfield-Jackson', country: 'Estados Unidos' },
            { code: 'LAX', city: 'Los Angeles', name: 'Los Angeles International Airport', country: 'Estados Unidos' },
            { code: 'SFO', city: 'São Francisco', name: 'San Francisco International Airport', country: 'Estados Unidos' },
            { code: 'ORD', city: 'Chicago', name: "O'Hare", country: 'Estados Unidos' },
            { code: 'BOS', city: 'Boston', name: 'Logan', country: 'Estados Unidos' },
            { code: 'FLL', city: 'Fort Lauderdale', name: 'Fort Lauderdale–Hollywood', country: 'Estados Unidos' },
            { code: 'LAS', city: 'Las Vegas', name: 'Harry Reid', country: 'Estados Unidos' },
            { code: 'AMS', city: 'Amsterdã', name: 'Schiphol', country: 'Países Baixos' },
            { code: 'FRA', city: 'Frankfurt', name: 'Frankfurt Airport', country: 'Alemanha' },
            { code: 'MUC', city: 'Munique', name: 'Franz Josef Strauss', country: 'Alemanha' },
            { code: 'BCN', city: 'Barcelona', name: 'Josep Tarradellas Barcelona-El Prat', country: 'Espanha' },
            { code: 'ZRH', city: 'Zurique', name: 'Zurich Airport', country: 'Suíça' },
            { code: 'VIE', city: 'Viena', name: 'Vienna International Airport', country: 'Áustria' },
            { code: 'IST', city: 'Istambul', name: 'Istanbul Airport', country: 'Turquia' },
            { code: 'ATH', city: 'Atenas', name: 'Eleftherios Venizelos', country: 'Grécia' },
            { code: 'DXB', city: 'Dubai', name: 'Dubai International Airport', country: 'Emirados Árabes Unidos' },
            { code: 'DOH', city: 'Doha', name: 'Hamad International Airport', country: 'Catar' },
            { code: 'NRT', city: 'Tóquio', name: 'Narita', country: 'Japão' },
            { code: 'HND', city: 'Tóquio', name: 'Haneda', country: 'Japão' },
            { code: 'ICN', city: 'Seul', name: 'Incheon', country: 'Coreia do Sul' },
            { code: 'SIN', city: 'Singapura', name: 'Changi', country: 'Singapura' },
            { code: 'BKK', city: 'Bangkok', name: 'Suvarnabhumi', country: 'Tailândia' },
            { code: 'HKG', city: 'Hong Kong', name: 'Hong Kong International Airport', country: 'Hong Kong' },
            { code: 'SYD', city: 'Sydney', name: 'Kingsford Smith', country: 'Austrália' },
            { code: 'MEL', city: 'Melbourne', name: 'Melbourne Airport', country: 'Austrália' },
            { code: 'JNB', city: 'Joanesburgo', name: 'O. R. Tambo', country: 'África do Sul' },
            { code: 'CPT', city: 'Cidade do Cabo', name: 'Cape Town International Airport', country: 'África do Sul' },
            { code: 'CAI', city: 'Cairo', name: 'Cairo International Airport', country: 'Egito' },
            { code: 'CMN', city: 'Casablanca', name: 'Mohammed V', country: 'Marrocos' }
        ];

        document.querySelectorAll('[data-airport-picker]').forEach((picker) => {
            const input = picker.querySelector('input');
            const list = picker.querySelector('[role="listbox"]');
            let options = [];
            let activeIndex = -1;

            const normalize = (value) => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

            const selectAirport = (airport) => {
                input.value = airport.code;
                input.setAttribute('aria-expanded', 'false');
                input.removeAttribute('aria-activedescendant');
                list.hidden = true;
                activeIndex = -1;
            };

            const renderOptions = () => {
                const query = normalize(input.value.trim());
                const matches = airports.filter((airport) => {
                    const searchable = normalize(`${airport.code} ${airport.city} ${airport.name} ${airport.country || ''}`);
                    return !query || searchable.includes(query);
                }).slice(0, 10);

                list.replaceChildren();
                options = [];
                activeIndex = -1;
                input.removeAttribute('aria-activedescendant');

                if (matches.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'airport-empty';
                    empty.textContent = 'Nenhum aeroporto encontrado.';
                    list.append(empty);
                } else {
                    matches.forEach((airport, index) => {
                        const option = document.createElement('button');
                        option.type = 'button';
                        option.className = 'airport-option';
                        option.id = `${list.id}-option-${index}`;
                        option.setAttribute('role', 'option');
                        option.setAttribute('aria-selected', 'false');

                        const details = document.createElement('span');
                        details.className = 'airport-option-details';
                        const city = document.createElement('strong');
                        city.textContent = airport.city;
                        const name = document.createElement('span');
                        name.className = 'airport-option-name';
                        name.textContent = [airport.name, airport.country].filter(Boolean).join(' · ');
                        details.append(city, name);

                        const code = document.createElement('span');
                        code.className = 'airport-code';
                        code.textContent = airport.code;
                        option.append(details, code);
                        option.addEventListener('mousedown', (event) => event.preventDefault());
                        option.addEventListener('click', () => selectAirport(airport));
                        list.append(option);
                        options.push(option);
                    });
                }

                list.hidden = false;
                input.setAttribute('aria-expanded', 'true');
            };

            const setActiveOption = (index) => {
                activeIndex = (index + options.length) % options.length;
                options.forEach((option, optionIndex) => {
                    const isActive = optionIndex === activeIndex;
                    option.classList.toggle('is-active', isActive);
                    option.setAttribute('aria-selected', String(isActive));
                });
                input.setAttribute('aria-activedescendant', options[activeIndex].id);
                options[activeIndex].scrollIntoView({ block: 'nearest' });
            };

            input.addEventListener('focus', renderOptions);
            input.addEventListener('input', renderOptions);
            input.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowDown' && !list.hidden && options.length) {
                    event.preventDefault();
                    setActiveOption(activeIndex + 1);
                } else if (event.key === 'ArrowUp' && !list.hidden && options.length) {
                    event.preventDefault();
                    setActiveOption(activeIndex <= 0 ? options.length - 1 : activeIndex - 1);
                } else if (event.key === 'Enter' && !list.hidden && activeIndex >= 0) {
                    event.preventDefault();
                    options[activeIndex].click();
                } else if (event.key === 'Escape' && !list.hidden) {
                    list.hidden = true;
                    input.setAttribute('aria-expanded', 'false');
                    input.removeAttribute('aria-activedescendant');
                }
            });
            input.addEventListener('blur', () => {
                window.setTimeout(() => {
                    list.hidden = true;
                    input.setAttribute('aria-expanded', 'false');
                    input.removeAttribute('aria-activedescendant');
                }, 150);
            });
        });
    </script>
@endsection
