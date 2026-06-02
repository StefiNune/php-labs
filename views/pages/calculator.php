<div class="calculator">
    <div class="calc-display">
        <input type="text" id="calc-expression" placeholder="0" readonly>
        <div class="calc-result" id="calc-result"></div>
    </div>
    <div class="calc-buttons">
        <button class="calc-btn clear" onclick="clearCalc()">C</button>
        <button class="calc-btn" onclick="addToCalc('7')">7</button>
        <button class="calc-btn" onclick="addToCalc('8')">8</button>
        <button class="calc-btn" onclick="addToCalc('9')">9</button>
        <button class="calc-btn operator" onclick="addToCalc('/')">÷</button>
        
        <button class="calc-btn" onclick="addToCalc('4')">4</button>
        <button class="calc-btn" onclick="addToCalc('5')">5</button>
        <button class="calc-btn" onclick="addToCalc('6')">6</button>
        <button class="calc-btn operator" onclick="addToCalc('*')">×</button>
        
        <button class="calc-btn" onclick="addToCalc('1')">1</button>
        <button class="calc-btn" onclick="addToCalc('2')">2</button>
        <button class="calc-btn" onclick="addToCalc('3')">3</button>
        <button class="calc-btn operator" onclick="addToCalc('-')">-</button>
        
        <button class="calc-btn" onclick="addToCalc('0')">0</button>
        <button class="calc-btn" onclick="addToCalc('.')">.</button>
        <button class="calc-btn equals" onclick="calculateResult()">=</button>
        <button class="calc-btn operator" onclick="addToCalc('+')">+</button>
    </div>
</div>

<script>
    let calcExpression = '';
    const calcInput = document.getElementById('calc-expression');
    const calcResult = document.getElementById('calc-result');
    
    function addToCalc(val) {
        calcExpression += val;
        calcInput.value = calcExpression;
        calcResult.innerHTML = '';
    }
    
    function clearCalc() {
        calcExpression = '';
        calcInput.value = '';
        calcResult.innerHTML = '';
    }
    
    async function calculateResult() {
        if (!calcExpression) return;
        
        try {
            const response = await fetch('/calculator/calculate', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'expression=' + encodeURIComponent(calcExpression)
            });
            const data = await response.json();
            if (data.result !== undefined) {
                calcResult.innerHTML = '= ' + data.result;
                calcExpression = data.result;
                calcInput.value = calcExpression;
            } else {
                calcResult.innerHTML = 'Ошибка';
            }
        } catch (e) {
            calcResult.innerHTML = 'Ошибка';
        }
    }
</script>