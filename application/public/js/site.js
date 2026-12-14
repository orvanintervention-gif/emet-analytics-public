const menuToggle = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('#main-nav');

if (menuToggle && mainNav) {
  menuToggle.addEventListener('click', () => {
    const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!isExpanded));
    menuToggle.querySelector('.sr-only').textContent = isExpanded ? 'Ouvrir le menu' : 'Fermer le menu';
    mainNav.classList.toggle('is-open', !isExpanded);
  });

  mainNav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      menuToggle.setAttribute('aria-expanded', 'false');
      menuToggle.querySelector('.sr-only').textContent = 'Ouvrir le menu';
      mainNav.classList.remove('is-open');
    });
  });
}

document.querySelectorAll('[data-request-wizard]').forEach((form) => {
  const steps = [...form.querySelectorAll('[data-request-step]')];
  const progress = form.querySelector('[data-wizard-progress]');
  const progressLabel = form.querySelector('[data-wizard-progress-label]');
  const progressBar = form.querySelector('[data-wizard-progressbar]');
  const progressFill = form.querySelector('[data-wizard-progress-fill]');
  const indicators = [...form.querySelectorAll('[data-wizard-indicator]')];
  const controls = form.querySelector('[data-wizard-controls]');
  const backButton = form.querySelector('[data-wizard-back]');
  const nextButton = form.querySelector('[data-wizard-next]');
  const submitButton = form.querySelector('[data-wizard-submit]');
  const stepState = form.querySelector('[data-wizard-state]');
  const summary = form.querySelector('[data-quote-summary]');

  if (steps.length === 0 || !progress || !controls || !backButton || !nextButton || !submitButton) {
    return;
  }

  let activeStep = 0;

  const stepTitle = (step) => step.querySelector('legend')?.textContent?.replace(/^\d+\.\s*/, '').trim() ?? '';

  const updateSummary = () => {
    if (!summary) {
      return;
    }

    const objective = form.querySelector('[name="objective"]');
    const quoteDate = form.querySelector('[name="quote_date"]');
    const quotedAmount = form.querySelector('[name="quoted_amount"]');
    const quoteFile = form.querySelector('[name="quote_file"]');
    const description = form.querySelector('[name="description"]');
    const entries = [
      ['Nom', form.querySelector('[name="name"]')?.value],
      ['Email', form.querySelector('[name="email"]')?.value],
      ['Téléphone', form.querySelector('[name="phone"]')?.value],
      ['Prestataire', form.querySelector('[name="provider"]')?.value],
      ['Date du devis', quoteDate?.value],
      ['Montant indiqué', quotedAmount?.value ? `${quotedAmount.value} €` : ''],
      ['Périmètre', description?.value?.trim()],
      ['Objectif', objective?.selectedOptions?.[0]?.textContent],
      ['Fichier joint', quoteFile?.files?.[0]?.name],
    ].filter(([, value]) => value?.trim());

    const terms = entries.flatMap(([label, value]) => {
      const term = document.createElement('dt');
      const detail = document.createElement('dd');
      term.textContent = label;
      detail.textContent = value;

      return [term, detail];
    });

    summary.replaceChildren(...terms);
  };

  const showStep = (stepIndex, focus = true) => {
    activeStep = Math.max(0, Math.min(stepIndex, steps.length - 1));
    steps.forEach((step, index) => {
      step.hidden = index !== activeStep;
    });

    const current = activeStep + 1;
    const total = steps.length;
    const title = stepTitle(steps[activeStep]);
    const stateText = `Étape ${current} sur ${total} : ${title}`;

    progress.hidden = false;
    controls.hidden = false;
    if (progressLabel) progressLabel.textContent = stateText;
    if (stepState) stepState.textContent = `Étape ${current} sur ${total}`;
    if (progressBar) progressBar.setAttribute('aria-valuenow', String(current));
    if (progressFill) progressFill.style.width = `${(current / total) * 100}%`;
    indicators.forEach((indicator, index) => {
      if (index === activeStep) {
        indicator.setAttribute('aria-current', 'step');
      } else {
        indicator.removeAttribute('aria-current');
      }
    });

    backButton.disabled = activeStep === 0;
    nextButton.hidden = activeStep === total - 1;
    submitButton.hidden = activeStep !== total - 1;

    if (activeStep === total - 1) {
      updateSummary();
    }

    if (focus) {
      const legend = steps[activeStep].querySelector('legend');

      if (legend) {
        legend.tabIndex = -1;
        legend.focus();
      }
    }
  };

  const validateStep = (stepIndex) => {
    const invalidField = [...steps[stepIndex].querySelectorAll('input, select, textarea')]
      .find((field) => field.willValidate && !field.checkValidity());

    if (invalidField) {
      invalidField.reportValidity();

      return false;
    }

    return true;
  };

  nextButton.addEventListener('click', () => {
    if (validateStep(activeStep)) {
      showStep(activeStep + 1);
    }
  });

  backButton.addEventListener('click', () => showStep(activeStep - 1));

  form.addEventListener('keydown', (event) => {
    const target = event.target;

    if (event.key === 'Enter' && target instanceof HTMLInputElement && !['checkbox', 'file', 'submit'].includes(target.type) && activeStep < steps.length - 1) {
      event.preventDefault();
      nextButton.click();
    }
  });

  form.addEventListener('submit', (event) => {
    const firstInvalidStep = steps.findIndex((step) => [...step.querySelectorAll('input, select, textarea')]
      .some((field) => field.willValidate && !field.checkValidity()));

    if (firstInvalidStep !== -1) {
      event.preventDefault();
      showStep(firstInvalidStep, false);
      steps[firstInvalidStep].querySelector(':invalid')?.reportValidity();
    }
  });

  const serverErrorStep = steps.findIndex((step) => step.hasAttribute('data-wizard-server-error'));
  showStep(serverErrorStep === -1 ? 0 : serverErrorStep, false);
});

document.querySelectorAll('form[method="POST"]').forEach((form) => {
  form.addEventListener('submit', () => {
    const submitButton = form.querySelector('button[type="submit"]');

    if (!submitButton || !form.checkValidity()) {
      return;
    }

    submitButton.disabled = true;
    submitButton.dataset.originalLabel = submitButton.textContent;
    submitButton.textContent = 'Envoi en cours…';
    submitButton.setAttribute('aria-busy', 'true');
  });
});

const estimatorForm = document.querySelector('[data-estimator-form]');

if (estimatorForm) {
  const resultRegion = estimatorForm.querySelector('[data-estimator-result]');
  const endpoint = estimatorForm.dataset.previewUrl;
  let previewTimer;
  let latestPreview = 0;

  const readAnswers = () => {
    const answers = {};

    for (const [name, value] of new FormData(estimatorForm).entries()) {
      const match = name.match(/^estimate_answers\[([a-z_]+)\](\[\])?$/);

      if (!match || value === '') {
        continue;
      }

      if (match[2]) {
        answers[match[1]] ??= [];
        answers[match[1]].push(value);
      } else {
        answers[match[1]] = value;
      }
    }

    return answers;
  };

  const updatePreview = async () => {
    const answers = readAnswers();

    if (!answers.type || !resultRegion) {
      return;
    }

    const previewNumber = ++latestPreview;
    resultRegion.setAttribute('aria-busy', 'true');

    try {
      const response = await fetch(endpoint, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': estimatorForm.querySelector('input[name="_token"]')?.value ?? '',
        },
        body: JSON.stringify({ estimate_answers: answers }),
      });

      if (!response.ok) {
        throw new Error('Aperçu indisponible');
      }

      const result = await response.json();

      if (previewNumber !== latestPreview) {
        return;
      }

      const label = document.createElement('strong');
      label.textContent = result.complexity_label;
      const details = document.createElement('p');
      details.textContent = result.estimate_range_available
        ? `Fourchette indicative : ${Number(result.estimate_min).toLocaleString('fr-FR')} € à ${Number(result.estimate_max).toLocaleString('fr-FR')} €, à confirmer après étude. TVA non applicable, art. L. 223-3 du CIBS.`
        : 'Aucun prix automatique n’est configuré. La fourchette sera établie après cadrage.';
      const validation = document.createElement('p');
      validation.textContent = 'Ce résultat est indicatif et demande une validation humaine.';
      resultRegion.replaceChildren(label, details, validation);
    } catch {
      if (previewNumber === latestPreview) {
        resultRegion.textContent = 'L’aperçu est momentanément indisponible. Votre demande peut quand même être transmise.';
      }
    } finally {
      if (previewNumber === latestPreview) {
        resultRegion.removeAttribute('aria-busy');
      }
    }
  };

  const queuePreview = () => {
    window.clearTimeout(previewTimer);
    previewTimer = window.setTimeout(updatePreview, 250);
  };

  estimatorForm.addEventListener('input', queuePreview);
  estimatorForm.addEventListener('change', queuePreview);
}

const cookieBanner = document.querySelector('[data-cookie-banner]');
const cookieDialog = document.querySelector('[data-cookie-dialog]');
const cookieAnalytics = document.querySelector('[data-cookie-analytics]');
const cookieAdvertising = document.querySelector('[data-cookie-advertising]');
const trackingConfig = document.querySelector('[data-emet-tracking]');
const cookieStorageKey = 'emet-privacy-choice-v1';
const cookieChoiceMaxAgeMs = 180 * 24 * 60 * 60 * 1000;
let memoryCookieChoice = null;
const memoryConversions = new Set();
const allowedFormTypes = new Set(['project', 'idea', 'estimate', 'founder', 'custom', 'environment', 'other', 'quote', 'callback', 'assistant_handoff']);
const allowedLeadTypes = new Set([...allowedFormTypes, 'assistant']);
const analyticsEventNames = new Set(['view_content', 'form_start', 'assistant_open', 'assistant_response', 'cta_click', 'contact_click']);
const allowedCtaIds = new Set(['founder_offer', 'custom_offer', 'project_request', 'quote_request', 'callback_request', 'appointment_request']);
const allowedContentIds = new Set(['founder_offer', 'custom_offer', 'martha_case', 'orvan_case', 'project_portfolio', 'service_detail', 'contact', 'callback', 'appointment', 'project_request', 'environment_ia', 'other_project', 'immersion', 'method', 'autonomy', 'var']);
const allowedContentCategories = new Set(['offer', 'lead_form', 'portfolio', 'case_study', 'contact', 'service', 'information', 'service_area']);
const metaCustomEvents = new Map([
  ['form_start', 'EMETFormStart'],
  ['assistant_open', 'EMETAssistantOpen'],
  ['assistant_response', 'EMETAssistantResponse'],
  ['cta_click', 'EMETCtaClick'],
]);
const trackedForms = new WeakSet();
const trackedPageContent = new Set();

const isCurrentCookieChoice = (choice) => {
  const updatedAt = Date.parse(choice?.updatedAt ?? '');

  return choice?.version === 1
    && Number.isFinite(updatedAt)
    && updatedAt <= Date.now()
    && Date.now() - updatedAt < cookieChoiceMaxAgeMs;
};

const readCookieChoice = () => {
  try {
    const choice = JSON.parse(localStorage.getItem(cookieStorageKey) ?? 'null');

    if (isCurrentCookieChoice(choice)) {
      return choice;
    }

    if (choice) {
      localStorage.removeItem(cookieStorageKey);
    }
  } catch {
    // Browser storage can be unavailable; the current-page choice remains usable.
  }

  return isCurrentCookieChoice(memoryCookieChoice) ? memoryCookieChoice : null;
};

const consentState = (choice) => ({
  analytics_storage: choice.analytics ? 'granted' : 'denied',
  ad_storage: choice.advertising ? 'granted' : 'denied',
  ad_user_data: choice.advertising ? 'granted' : 'denied',
  ad_personalization: choice.advertising ? 'granted' : 'denied',
  functionality_storage: 'granted',
  security_storage: 'granted',
});

const loadGoogleTag = (measurementIds, choice) => {
  if (measurementIds.length === 0) {
    return;
  }

  window.dataLayer = window.dataLayer || [];
  window.gtag = window.gtag || function gtag() { window.dataLayer.push(arguments); };
  window.emetGoogleConfiguredIds = window.emetGoogleConfiguredIds || new Set();
  if (!window.emetGoogleConsentInitialized) {
    // Keep EMET measurement cookies separate from applications on subdomains.
    window.gtag('set', { cookie_domain: 'none', cookie_prefix: 'emet' });
    window.gtag('consent', 'default', {
      analytics_storage: 'denied',
      ad_storage: 'denied',
      ad_user_data: 'denied',
      ad_personalization: 'denied',
      functionality_storage: 'granted',
      security_storage: 'granted',
    });
    window.emetGoogleConsentInitialized = true;
  }
  window.gtag('consent', 'update', consentState(choice));
  if (!window.emetGoogleInitialized) {
    window.gtag('js', new Date());
    window.emetGoogleInitialized = true;
  }

  measurementIds.forEach((id) => {
    if (!window.emetGoogleConfiguredIds.has(id)) {
      window.gtag('config', id);
      window.emetGoogleConfiguredIds.add(id);
    }
  });

  if (!document.querySelector('[data-emet-google-tag]')) {
    const script = document.createElement('script');
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(measurementIds[0])}`;
    script.dataset.emetGoogleTag = 'true';
    document.head.append(script);
  }
};

const loadMetaPixel = (pixelId) => {
  if (!pixelId) {
    return;
  }

  if (!window.emetMetaPixelLoaded) {
    window.emetMetaPixelLoaded = true;
    window.fbq = window.fbq || function fbq() {
      window.fbq.callMethod ? window.fbq.callMethod.apply(window.fbq, arguments) : window.fbq.queue.push(arguments);
    };
    window.fbq.push = window.fbq;
    window.fbq.loaded = true;
    window.fbq.version = '2.0';
    window.fbq.queue = window.fbq.queue || [];
    window.fbq('init', pixelId);
    window.fbq('consent', 'grant');
    window.fbq('track', 'PageView');

    const script = document.createElement('script');
    script.async = true;
    script.src = 'https://connect.facebook.net/en_US/fbevents.js';
    document.head.append(script);
  } else {
    window.fbq('consent', 'grant');
  }
};

const pageContent = () => {
  const path = window.location.pathname.replace(/\/+$/, '') || '/';
  const knownPages = new Map([
    ['/application-emet', { content_id: 'founder_offer', content_category: 'offer' }],
    ['/application-emet/preparer', { content_id: 'founder_offer', content_category: 'lead_form' }],
    ['/sur-mesure', { content_id: 'custom_offer', content_category: 'offer' }],
    ['/sur-mesure/demande', { content_id: 'custom_offer', content_category: 'lead_form' }],
    ['/realisations', { content_id: 'project_portfolio', content_category: 'portfolio' }],
    ['/realisations/orvan-intervention', { content_id: 'orvan_case', content_category: 'case_study' }],
    ['/orvan', { content_id: 'orvan_case', content_category: 'case_study' }],
    ['/martha', { content_id: 'martha_case', content_category: 'case_study' }],
    ['/contact', { content_id: 'contact', content_category: 'contact' }],
    ['/demander-un-rappel', { content_id: 'callback', content_category: 'lead_form' }],
    ['/rendez-vous', { content_id: 'appointment', content_category: 'lead_form' }],
    ['/creer-un-projet', { content_id: 'project_request', content_category: 'lead_form' }],
    ['/idee-atypique', { content_id: 'project_request', content_category: 'lead_form' }],
    ['/environnement-ia', { content_id: 'environment_ia', content_category: 'service' }],
    ['/environnement-ia/demande', { content_id: 'environment_ia', content_category: 'lead_form' }],
    ['/autre-projet', { content_id: 'other_project', content_category: 'service' }],
    ['/immersion-emet', { content_id: 'immersion', content_category: 'service' }],
    ['/comment-on-travaille', { content_id: 'method', content_category: 'information' }],
    ['/autonomie', { content_id: 'autonomy', content_category: 'information' }],
    ['/var', { content_id: 'var', content_category: 'service_area' }],
  ]);

  if (knownPages.has(path)) {
    return knownPages.get(path);
  }

  if (/^\/solutions\/[a-z0-9-]+$/.test(path)) {
    return { content_id: 'service_detail', content_category: 'service' };
  }

  if (/^\/realisations\/[a-z0-9-]+$/.test(path)) {
    return { content_id: 'project_portfolio', content_category: 'case_study' };
  }

  return null;
};

const safeTrackingParameters = (eventName, parameters = {}) => {
  if (!parameters || typeof parameters !== 'object' || Array.isArray(parameters)) {
    parameters = {};
  }

  if (eventName === 'view_content') {
    return allowedContentIds.has(parameters.content_id) && allowedContentCategories.has(parameters.content_category)
      ? { content_id: parameters.content_id, content_category: parameters.content_category }
      : {};
  }

  if (eventName === 'form_start') {
    return allowedFormTypes.has(parameters.form_type) ? { form_type: parameters.form_type } : {};
  }

  if (eventName === 'assistant_response') {
    return parameters.response_type === 'answer' ? { response_type: 'answer' } : {};
  }

  if (eventName === 'cta_click') {
    return allowedCtaIds.has(parameters.cta_id) ? { cta_id: parameters.cta_id } : {};
  }

  if (eventName === 'contact_click') {
    return ['phone', 'email'].includes(parameters.method) ? { method: parameters.method } : {};
  }

  return {};
};

const applyTrackingChoice = (choice) => {
  if (!trackingConfig || !choice) {
    return;
  }

  const analyticsId = trackingConfig.dataset.googleAnalyticsId?.trim();
  const adsId = trackingConfig.dataset.googleAdsId?.trim();
  const conversionLabel = trackingConfig.dataset.googleAdsConversionLabel?.trim();
  const pixelId = trackingConfig.dataset.metaPixelId?.trim();
  const googleIds = [];

  if (choice.analytics && analyticsId) {
    googleIds.push(analyticsId);
  }

  if (choice.advertising && adsId) {
    googleIds.push(adsId);
  }

  loadGoogleTag([...new Set(googleIds)], choice);

  if (choice.advertising && pixelId) {
    loadMetaPixel(pixelId);
  }

  const content = pageContent();
  const contentPath = window.location.pathname;
  const analyticsContentKey = `${contentPath}:analytics`;
  const advertisingContentKey = `${contentPath}:advertising`;
  if (content && choice.analytics && analyticsId && !trackedPageContent.has(analyticsContentKey)) {
    trackAnalyticsEvent('view_content', content, { analytics: true, advertising: false });
    trackedPageContent.add(analyticsContentKey);
  }
  if (content && choice.advertising && pixelId && !trackedPageContent.has(advertisingContentKey)) {
    trackAnalyticsEvent('view_content', content, { analytics: false, advertising: true });
    trackedPageContent.add(advertisingContentKey);
  }

  const conversionWasSent = (conversionId, channel) => {
    const conversionKey = `emet-conversion:${conversionId}:${channel}`;

    if (memoryConversions.has(conversionKey)) {
      return true;
    }

    try {
      return sessionStorage.getItem(conversionKey) === 'sent';
    } catch {
      return false;
    }
  };
  const rememberConversion = (conversionId, channel) => {
    const conversionKey = `emet-conversion:${conversionId}:${channel}`;
    memoryConversions.add(conversionKey);

    try {
      sessionStorage.setItem(conversionKey, 'sent');
    } catch {
      // Keep this page from sending the same conversion more than once.
    }
  };

  document.querySelectorAll('[data-emet-conversion="lead"][data-emet-conversion-id]').forEach((conversionSurface) => {
    const conversionId = conversionSurface.dataset.emetConversionId;
    const leadType = allowedLeadTypes.has(conversionSurface.dataset.emetConversionType)
      ? conversionSurface.dataset.emetConversionType
      : 'project';

    if (conversionId && choice.analytics && analyticsId && window.gtag && !conversionWasSent(conversionId, 'analytics')) {
      window.gtag('event', 'generate_lead', { send_to: analyticsId, lead_type: leadType });
      rememberConversion(conversionId, 'analytics');
    }

    if (conversionId && choice.advertising && adsId && conversionLabel && window.gtag && !conversionWasSent(conversionId, 'ads')) {
      window.gtag('event', 'conversion', { send_to: `${adsId}/${conversionLabel}`, transaction_id: conversionId });
      rememberConversion(conversionId, 'ads');
    }

    if (conversionId && choice.advertising && pixelId && window.fbq && !conversionWasSent(conversionId, 'meta')) {
      window.fbq('track', 'Lead', { content_name: leadType, content_category: 'lead' });
      rememberConversion(conversionId, 'meta');
    }
  });
};

const trackAnalyticsEvent = (eventName, parameters = {}, channels = { analytics: true, advertising: true }) => {
  const choice = readCookieChoice();
  const analyticsId = trackingConfig?.dataset.googleAnalyticsId?.trim();
  const pixelId = trackingConfig?.dataset.metaPixelId?.trim();
  const safeParameters = safeTrackingParameters(eventName, parameters);

  if (!analyticsEventNames.has(eventName) || !choice || (eventName === 'view_content' && !safeParameters.content_id)) {
    return;
  }

  if (channels.analytics && choice.analytics && analyticsId && typeof window.gtag === 'function') {
    window.gtag('event', eventName, { ...safeParameters, send_to: analyticsId });
  }

  if (!channels.advertising || !choice.advertising || !pixelId || typeof window.fbq !== 'function') {
    return;
  }

  if (eventName === 'contact_click') {
    window.fbq('track', 'Contact', safeParameters);
  } else if (eventName === 'view_content') {
    window.fbq('track', 'ViewContent', {
      content_name: safeParameters.content_id,
      content_category: safeParameters.content_category,
    });
  } else if (metaCustomEvents.has(eventName)) {
    window.fbq('trackCustom', metaCustomEvents.get(eventName), safeParameters);
  }
};

window.emetTrackEvent = trackAnalyticsEvent;
window.emetTrackSuccessfulLead = (leadType) => {
  if (leadType !== 'assistant') {
    return;
  }

  const conversionSurface = document.querySelector('[data-emet-assistant-lead]');
  if (!conversionSurface || conversionSurface.dataset.emetConversionId) {
    return;
  }

  const randomId = window.crypto?.randomUUID?.() ?? `${Date.now()}-${Math.random().toString(36).slice(2)}`;
  conversionSurface.dataset.emetConversion = 'lead';
  conversionSurface.dataset.emetConversionId = `assistant-${randomId}`;
  conversionSurface.dataset.emetConversionType = 'assistant';
  applyTrackingChoice(readCookieChoice());
};

document.addEventListener('focusin', (event) => {
  const target = event.target;
  const form = target instanceof Element ? target.closest('form[data-emet-form]') : null;
  const formType = form?.dataset.emetForm;

  if (!form || !formType || !allowedFormTypes.has(formType) || trackedForms.has(form)) {
    return;
  }

  trackedForms.add(form);
  trackAnalyticsEvent('form_start', { form_type: formType });
});

document.addEventListener('click', (event) => {
  const target = event.target;

  if (!(target instanceof Element)) {
    return;
  }

  if (target.closest('[data-emet-chat-open]')) {
    trackAnalyticsEvent('assistant_open');
  }

  const contactLink = target.closest('a[href^="tel:"], a[href^="mailto:"]');
  if (contactLink) {
    trackAnalyticsEvent('contact_click', { method: contactLink.href.startsWith('tel:') ? 'phone' : 'email' });
    return;
  }

  const link = target.closest('a[href]');
  if (!link) {
    return;
  }

  const destination = new URL(link.href, window.location.href);
  if (destination.origin !== window.location.origin) {
    return;
  }

  const path = destination.pathname.replace(/\/+$/, '') || '/';
  const founderPaths = new Set(['/application-emet', '/application-emet/preparer']);
  const customPaths = new Set(['/sur-mesure', '/sur-mesure/demande']);
  const projectPaths = new Set(['/creer-un-projet', '/idee-atypique', '/environnement-ia/demande']);
  const quotePaths = new Set(['/comparer-un-devis']);
  const callbackPaths = new Set(['/demander-un-rappel']);
  const appointmentPaths = new Set(['/rendez-vous']);
  const ctaId = founderPaths.has(path) ? 'founder_offer'
    : customPaths.has(path) ? 'custom_offer'
      : projectPaths.has(path) ? 'project_request'
        : quotePaths.has(path) ? 'quote_request'
          : callbackPaths.has(path) ? 'callback_request'
            : appointmentPaths.has(path) ? 'appointment_request'
              : null;

  if (ctaId) {
    trackAnalyticsEvent('cta_click', { cta_id: ctaId });
  }
});

const saveCookieChoice = (analytics, advertising) => {
  const choice = {
    version: 1,
    essential: true,
    analytics: Boolean(analytics),
    advertising: Boolean(advertising),
    updatedAt: new Date().toISOString(),
  };

  memoryCookieChoice = choice;

  try {
    localStorage.setItem(cookieStorageKey, JSON.stringify(choice));
  } catch {
    // Keep the current page usable if browser storage is unavailable.
  }

  if (window.gtag) {
    window.gtag('consent', 'update', consentState(choice));
  }

  if (!choice.advertising && window.fbq) {
    window.fbq('consent', 'revoke');
  }

  if (!choice.analytics) {
    [...trackedPageContent].filter((key) => key.endsWith(':analytics')).forEach((key) => trackedPageContent.delete(key));
  }
  if (!choice.advertising) {
    [...trackedPageContent].filter((key) => key.endsWith(':advertising')).forEach((key) => trackedPageContent.delete(key));
  }

  const cookieNames = document.cookie.split(';').map((cookie) => cookie.split('=')[0].trim());
  const deleteCookie = (name) => {
    document.cookie = `${name}=; Max-Age=0; path=/; SameSite=Lax`;
  };

  if (!choice.analytics) {
    cookieNames.filter((name) => /^emet_(ga|gid|gat)(_|$)/i.test(name)).forEach(deleteCookie);
  }

  if (!choice.advertising) {
    cookieNames.filter((name) => /^emet_(gcl|gac)(_|$)|^_(fbp|fbc)(_|$)/i.test(name)).forEach(deleteCookie);
  }

  cookieBanner.hidden = true;
  cookieDialog?.close();
  applyTrackingChoice(choice);
};

if (cookieBanner && cookieDialog) {
  const savedChoice = readCookieChoice();

  if (savedChoice) {
    cookieBanner.hidden = true;
    applyTrackingChoice(savedChoice);
  } else {
    cookieBanner.hidden = false;
  }

  document.querySelector('[data-cookie-accept]')?.addEventListener('click', () => saveCookieChoice(true, true));
  document.querySelectorAll('[data-cookie-reject]').forEach((button) => {
    button.addEventListener('click', () => saveCookieChoice(false, false));
  });
  document.querySelector('[data-cookie-customize]')?.addEventListener('click', () => {
    const choice = readCookieChoice();
    cookieAnalytics.checked = Boolean(choice?.analytics);
    cookieAdvertising.checked = Boolean(choice?.advertising);
    cookieDialog.showModal();
  });
  document.querySelector('[data-cookie-open]')?.addEventListener('click', () => {
    const choice = readCookieChoice();
    cookieAnalytics.checked = Boolean(choice?.analytics);
    cookieAdvertising.checked = Boolean(choice?.advertising);
    cookieDialog.showModal();
  });
  document.querySelector('[data-cookie-save]')?.addEventListener('click', () => {
    saveCookieChoice(cookieAnalytics.checked, cookieAdvertising.checked);
  });
  cookieDialog.addEventListener('close', () => {
    if (!readCookieChoice()) {
      cookieBanner.hidden = false;
    }
  });
}
