document.addEventListener('DOMContentLoaded', () => {
  // GSAP hero entrance and flowing wave animation; graceful fallback if CDN is unavailable.
  if (window.gsap) {
    gsap.from('.eyebrow', {y:18, opacity:0, duration:.8, ease:'power3.out'});
    gsap.from('.hero-title', {y:42, opacity:0, duration:1.05, delay:.12, ease:'power4.out'});
    gsap.from('.hero-copy, .hero-content .btn', {y:20, opacity:0, duration:.8, delay:.35, stagger:.12, ease:'power3.out'});
    gsap.to('.wave-one', {xPercent:5, yPercent:-8, duration:12, repeat:-1, yoyo:true, ease:'sine.inOut'});
    gsap.to('.wave-two', {xPercent:-7, yPercent:6, duration:16, repeat:-1, yoyo:true, ease:'sine.inOut'});
    gsap.to('.wave-three', {xPercent:4, yPercent:8, duration:19, repeat:-1, yoyo:true, ease:'sine.inOut'});
  }
  const category = document.querySelector('#category'), usnWrap = document.querySelector('#usnWrap');
  if (category && usnWrap) category.addEventListener('change', () => {
    const show = category.value === 'PG';
    usnWrap.classList.toggle('d-none', !show);
  });
  const form = document.querySelector('#applicationForm');
  if (form) {
    const steps=[...form.querySelectorAll('.form-step')], next=document.querySelector('#nextStep'), prev=document.querySelector('#prevStep'), submit=document.querySelector('#submitForm'), bar=document.querySelector('#progressBar'), label=document.querySelector('#stepLabel'), pct=document.querySelector('#progressPct');
    let current=0;
    function update(){
      steps.forEach((s,i)=>s.classList.toggle('active',i===current));
      prev.disabled=current===0; next.classList.toggle('d-none',current===steps.length-1); submit.classList.toggle('d-none',current!==steps.length-1);
      const percent=Math.round((current+1)/steps.length*100); bar.style.width=percent+'%'; pct.textContent=percent+'%';
      label.textContent=`Step ${current+1} of ${steps.length} · ${['Personal details','Academic details','Course selection','Documents & declaration'][current]}`;
      if(window.gsap) gsap.fromTo(steps[current],{opacity:0,y:12},{opacity:1,y:0,duration:.35});
    }
    function validStep(){
      let ok=true;
      steps[current].querySelectorAll('input,select,textarea').forEach(el=>{
        if(el.type==='file' && !el.required) return;
        if(!el.checkValidity()){el.reportValidity();ok=false;}
      }); return ok;
    }
    next.addEventListener('click',()=>{if(validStep()&&current<steps.length-1){current++;update();}});
    prev.addEventListener('click',()=>{if(current>0){current--;update();}});
    form.addEventListener('submit',e=>{if(!validStep())e.preventDefault();});
    update();
  }
  // Subtle reveal on scroll
  const observer = new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}}),{threshold:.12});
  document.querySelectorAll('.path-card,.programme-card,.contact-card,.image-feature').forEach(el=>observer.observe(el));
});

// Registration autocomplete: country -> state -> city, plus country-scoped colleges.
document.addEventListener('DOMContentLoaded', () => {
  const country = document.querySelector('#countryField');
  const state = document.querySelector('#stateField');
  const city = document.querySelector('#cityField');
  const institution = document.querySelector('#institutionField');
  const stateList = document.querySelector('#stateSuggestions');
  const cityList = document.querySelector('#citySuggestions');
  const collegeList = document.querySelector('#collegeSuggestions');
  if (!country || !state || !city) return;

  const fillList = (list, values) => {
    if (!list) return;
    list.replaceChildren(...[...new Set(values)].filter(Boolean).sort().map(value => {
      const option = document.createElement('option'); option.value = value; return option;
    }));
  };
  const postJSON = async (url, body) => {
    const response = await fetch(url, {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(body)});
    if (!response.ok) throw new Error('Location service unavailable');
    return response.json();
  };
  let colleges = [];
  async function loadStates() {
    fillList(stateList, []); fillList(cityList, []);
    if (!country.value) return;
    try {
      const data = await postJSON('https://countriesnow.space/api/v0.1/countries/states', {country:country.value});
      fillList(stateList, (data.data?.states || []).map(x => x.name));
    } catch (e) { console.info('State suggestions are temporarily unavailable.'); }
  }
  async function loadCities() {
    fillList(cityList, []);
    if (!country.value || !state.value.trim()) return;
    try {
      const data = await postJSON('https://countriesnow.space/api/v0.1/countries/state/cities', {country:country.value, state:state.value.trim()});
      fillList(cityList, data.data || []);
    } catch (e) { console.info('City suggestions are temporarily unavailable.'); }
  }
  async function loadColleges() {
    fillList(collegeList, []); colleges = [];
    if (!country.value || !institution) return;
    try {
      const response = await fetch('https://universities.hipolabs.com/search?country=' + encodeURIComponent(country.value));
      if (!response.ok) throw new Error('College service unavailable');
      colleges = await response.json();
      updateCollegeSuggestions();
    } catch (e) { console.info('College suggestions are temporarily unavailable.'); }
  }
  function updateCollegeSuggestions() {
    if (!institution || !collegeList) return;
    const term = institution.value.trim().toLowerCase();
    const region = state.value.trim().toLowerCase();
    let matches = colleges.filter(item => !term || item.name?.toLowerCase().includes(term));
    // University directories do not consistently publish state metadata; use state text as an additional name filter when it matches.
    if (region && matches.length > 0) {
      const regionMatches = matches.filter(item => item.name?.toLowerCase().includes(region));
      if (regionMatches.length) matches = regionMatches;
    }
    fillList(collegeList, matches.slice(0, 30).map(item => item.name));
  }
  country.addEventListener('change', () => { state.value=''; city.value=''; if (institution) institution.value=''; loadStates(); loadColleges(); });
  state.addEventListener('change', loadCities);
  state.addEventListener('blur', loadCities);
  if (institution) institution.addEventListener('input', updateCollegeSuggestions);
  // Populate suggestions for a previously selected country after a validation retry.
  if (country.value) { loadStates(); loadColleges(); }
});
