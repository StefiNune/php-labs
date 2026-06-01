const OPERATORS = ["+", "-", "*", "/", "^"];
const KEYS_TO_TEXT = {
  "+": "+",
  "-": "-",
  "*": "*",
  "/": "/",
  "^": "^",
  "(": "(",
  ")": ")",
  ".": ".",
  ",": ".",
  p: "pi",
  e: "e",
  s: "sqrt(",
  l: "ln(",
  g: "log(",
  f: "fact(",
};

const exprDisplayEl = document.getElementById("expr-display");
const resultDisplayEl = document.getElementById("result-display");

const calcForm = document.getElementById("calc-form");
const expressionInput = document.getElementById("form-expr");

let expression = "";

function init() {
  const params = new URLSearchParams(window.location.search);
  const expr = params.get("expr");
  const result = params.get("result");
  const error = params.get("error");

  if (expr) {
    setExpression(expr);
  }
  if (result !== null) {
    showResult(result, false);
  } else if (error) {
    showResult(error, true);
  }
}

function updateDisplay() {
  exprDisplayEl.textContent = expression || "";
}

function setExpression(expr) {
  expression = expr;
  updateDisplay();
}

function showResult(text, isError) {
  resultDisplayEl.textContent = text;
  resultDisplayEl.className = isError ? "error" : "";
}

function appendText(val) {
  setExpression(expression + val);
  clearResult();
}

function deleteLast() {
  const keywords = ["sqrt(", "fact(", "log(", "ln(", "pi", "e"];
  for (const kw of keywords) {
    if (expression.endsWith(kw)) {
      setExpression(expression.slice(0, -kw.length));
      clearResult();
      return;
    }
  }
  setExpression(expression.slice(0, -1));
  clearResult();
}

function clearAll() {
  setExpression("");
  showResult("", false);
  history.replaceState(null, "", window.location.pathname);
}

function clearResult() {
  if (resultDisplayEl.textContent) {
    resultDisplayEl.textContent = "";
    resultDisplayEl.className = "";
  }
}

function calculate() {
  if (!expression.trim()) return;
  expressionInput.value = expression;
  calcForm.submit();
}

document.addEventListener("keydown", function (e) {
  const { key } = e;
  if (/^\d$/.test(key)) {
    appendText(key);
    return;
  }
  switch (key) {
    case "Enter":
    case "=":
      e.preventDefault();
      calculate();
      return;
    case "Backspace":
      deleteLast();
      return;
    case "Escape":
    case "Delete":
      clearAll();
      return;
    default:
      const text = KEYS_TO_TEXT[key];
      if (text) {
        appendText(text);
      }
      return;
  }
});

init();
