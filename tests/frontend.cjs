const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const context = {window: {}, document: {addEventListener() {}}, console};
vm.createContext(context);
vm.runInContext(fs.readFileSync('assets/js/regex_validator.js', 'utf8'), context);
let count = 0;
for (const [rule, value, expected] of [
 ['phone','0901234567',true], ['phone','0|01234567',false],
 ['score','0',true],['score','10.00',true],['score','10.01',false],
 ['score','abc',false],['cccd','079208001234',true],['cccd','123',false],
 ['sbd','100101',true],['sbd','10010',false],['email','student@example.com',true]
]) { assert.equal(context.window.testRegex(rule,value).isValid, expected, `${rule}: ${value}`); count++; }
vm.runInContext(fs.readFileSync('assets/js/main.js', 'utf8'), context);
let submit;
const classes = { add(){}, remove(){} };
const feedback = {textContent: '', style: {}};
const form = {querySelectorAll: ()=> inputs, addEventListener(event,callback) {submit = callback;}};
const input = (rule, value, required) => ({value, required, classList: classes,
 getAttribute:()=>rule, parentNode: {querySelector:()=>feedback},
 closest:()=>form, addEventListener(){}});
const inputs = [input('score','8.5',true), input('score','',false)];
context.document.querySelectorAll = () => inputs;
context.alert = ()=>{};
context.initRegexValidation();
let prevented = false;
submit({preventDefault(){prevented=true;}});
assert.equal(prevented,false,'Optional empty arbitration score must not block submission'); count++;
inputs[0].value='11';
submit({preventDefault(){prevented=true;}});
assert.equal(prevented,true,'Invalid required score must block submission'); count++;
console.log(`Completed ${count} frontend checks.`);
