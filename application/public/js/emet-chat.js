const emetChatDialog = document.querySelector('[data-emet-chat-dialog]');

if (emetChatDialog) {
  const feed = emetChatDialog.querySelector('[data-emet-chat-feed]');
  const messagesContainer = emetChatDialog.querySelector('[data-emet-chat-messages]');
  const welcome = emetChatDialog.querySelector('[data-emet-chat-welcome]');
  const conversation = emetChatDialog.querySelector('[data-emet-chat-conversation]');
  const composer = emetChatDialog.querySelector('[data-emet-chat-composer]');
  const messageInput = composer.querySelector('[name="message"]');
  const sendButton = composer.querySelector('button[type="submit"]');
  const aiNoticeInput = composer.querySelector('[name="ai_notice_accepted"]');
  const alert = emetChatDialog.querySelector('[data-emet-chat-alert]');
  const alertText = emetChatDialog.querySelector('[data-emet-chat-alert-text]');
  const retryButton = emetChatDialog.querySelector('[data-emet-chat-retry]');
  const handoffPrompt = emetChatDialog.querySelector('[data-emet-chat-handoff-prompt]');
  const handoffForm = emetChatDialog.querySelector('[data-emet-chat-handoff-form]');
  const handoffError = emetChatDialog.querySelector('[data-emet-chat-handoff-error]');
  const handoffFields = handoffForm.querySelector('[data-emet-chat-handoff-fields]');
  const handoffReview = handoffForm.querySelector('[data-emet-chat-review]');
  const reviewOpenButton = handoffForm.querySelector('[data-emet-chat-review-open]');
  const reviewEditButton = handoffForm.querySelector('[data-emet-chat-review-edit]');
  const handoffConfirmButton = handoffForm.querySelector('[data-emet-chat-handoff-confirm]');
  const handoffSuccess = emetChatDialog.querySelector('[data-emet-chat-handoff-success]');
  const handoffSuccessMessage = emetChatDialog.querySelector('[data-emet-chat-handoff-success-message]');
  const contactPreference = handoffForm.querySelector('[name="preferred_contact"]');
  const phoneInput = handoffForm.querySelector('[name="phone"]');
  const phoneHint = handoffForm.querySelector('[data-emet-chat-phone-hint]');
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
  let lastOpener = null;
  let messagePending = false;
  let handoffPending = false;
  let historyPending = false;
  let conversationLimitReached = false;

  const scrollToLatest = () => {
    feed.scrollTop = feed.scrollHeight;
  };

  const showAlert = (message, canRetry = true) => {
    alertText.textContent = message;
    retryButton.hidden = !canRetry;
    alert.hidden = false;
  };

  const hideAlert = () => {
    alert.hidden = true;
  };

  const requestJson = async (url, options = {}, timeoutMs = 30000) => {
    const controller = new AbortController();
    const timer = window.setTimeout(() => controller.abort(), timeoutMs);

    try {
      const response = await fetch(url, {
        credentials: 'same-origin',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'X-Requested-With': 'XMLHttpRequest',
        },
        signal: controller.signal,
        ...options,
      });
      const data = await response.json().catch(() => ({}));

      if (!response.ok) {
        const error = new Error(data.error?.message ?? data.message ?? 'Le service ne répond pas pour le moment.');
        error.status = response.status;
        error.code = data.error?.code ?? '';
        throw error;
      }

      return data;
    } finally {
      window.clearTimeout(timer);
    }
  };

  const messageError = (error) => {
    if (error.code === 'conversation_limit') {
      return 'Cet échange a atteint sa limite de messages. Vous pouvez demander une réponse de l’équipe ou utiliser le formulaire de projet.';
    }

    if (error.status === 503 || error.code === 'assistant_unavailable') {
      return 'L’assistant ÉMET est indisponible pour le moment. Aucune réponse IA n’a été obtenue. Vous pouvez demander une réponse de l’équipe ou utiliser le formulaire de projet.';
    }

    if (error.status === 429) {
      return 'Vous avez envoyé plusieurs messages rapprochés. Attendez un moment avant de réessayer, ou utilisez le formulaire de projet.';
    }

    if (error.status === 419) {
      return 'Votre session a expiré. Rechargez cette page avant de réessayer, ou utilisez le formulaire de projet.';
    }

    if (error.name === 'AbortError') {
      return 'La réponse prend trop de temps. Réessayez ou utilisez le formulaire de projet.';
    }

    return 'Nous n’avons pas pu obtenir de réponse. Réessayez ou utilisez le formulaire de projet.';
  };

  const appendMessage = (role, content) => {
    const item = document.createElement('article');
    item.className = `emet-chat-message emet-chat-message-${role}`;
    item.setAttribute('aria-label', role === 'user' ? 'Vous' : 'Assistant ÉMET');

    if (role === 'assistant') {
      const avatar = document.createElement('span');
      avatar.className = 'emet-chat-message-avatar';
      avatar.setAttribute('aria-hidden', 'true');
      const logo = document.createElement('img');
      logo.src = '/images/emet-assistant-robot.png';
      logo.alt = '';
      avatar.append(logo);
      item.append(avatar);
    }

    const bubble = document.createElement('div');
    bubble.className = 'emet-chat-message-content';
    const label = document.createElement('small');
    label.textContent = role === 'user' ? 'Vous' : 'Assistant ÉMET · IA';
    bubble.append(label);
    if (role === 'assistant') {
      if (content.trim()) {
        appendFormattedAnswer(bubble, content);
      } else {
        bubble.append(document.createElement('p'));
      }
    } else {
      const paragraph = document.createElement('p');
      paragraph.textContent = content;
      bubble.append(paragraph);
    }
    item.append(bubble);
    messagesContainer.append(item);
    welcome.hidden = true;
    scrollToLatest();
    return item;
  };

  const appendInlineFormatting = (element, line) => {
    const emphasisPattern = /\*\*(.+?)\*\*/g;
    let previousIndex = 0;
    let match;

    while ((match = emphasisPattern.exec(line)) !== null) {
      element.append(document.createTextNode(line.slice(previousIndex, match.index)));
      const strong = document.createElement('strong');
      strong.textContent = match[1];
      element.append(strong);
      previousIndex = match.index + match[0].length;
    }

    element.append(document.createTextNode(line.slice(previousIndex)));
  };

  const appendFormattedAnswer = (container, answer) => {
    let currentList = null;
    let currentListType = '';
    let paragraphLines = [];

    const flushParagraph = () => {
      if (paragraphLines.length === 0) return;
      const paragraph = document.createElement('p');
      appendInlineFormatting(paragraph, paragraphLines.join(' '));
      container.append(paragraph);
      paragraphLines = [];
    };

    const flushList = () => {
      if (currentList) container.append(currentList);
      currentList = null;
      currentListType = '';
    };

    answer.split(/\r?\n/).forEach((rawLine) => {
      const line = rawLine.trim();
      if (!line) {
        flushParagraph();
        flushList();
        return;
      }

      const heading = line.match(/^#{1,3}\s+(.+)$/);
      const listItem = line.match(/^(?:[-*•]\s+|\d+[.)]\s+)(.+)$/);
      if (heading) {
        flushParagraph();
        flushList();
        const title = document.createElement('h3');
        appendInlineFormatting(title, heading[1]);
        container.append(title);
        return;
      }

      if (listItem) {
        flushParagraph();
        const listType = /^\d/.test(line) ? 'ol' : 'ul';
        if (currentListType !== listType) {
          flushList();
          currentList = document.createElement(listType);
          currentListType = listType;
        }
        const item = document.createElement('li');
        appendInlineFormatting(item, listItem[1]);
        currentList.append(item);
        return;
      }

      flushList();
      paragraphLines.push(line);
    });

    flushParagraph();
    flushList();
  };

  const appendTyping = () => {
    const item = appendMessage('assistant', '');
    item.setAttribute('aria-label', 'L’assistant prépare une réponse');
    const paragraph = item.querySelector('p');
    paragraph.setAttribute('role', 'status');
    paragraph.innerHTML = '<span class="sr-only">L’assistant prépare une réponse</span><span class="emet-chat-typing-dots" aria-hidden="true"><span></span><span></span><span></span></span>';
    return item;
  };

  const renderHistory = (messages) => {
    messagesContainer.replaceChildren();
    const validMessages = Array.isArray(messages) ? messages.filter((message) => ['user', 'assistant'].includes(message.role) && typeof message.content === 'string') : [];
    welcome.hidden = validMessages.length > 0;
    validMessages.forEach((message) => appendMessage(message.role, message.content));
    handoffPrompt.hidden = validMessages.length === 0;
    if (validMessages.length === 0) {
      conversationLimitReached = false;
    }
    scrollToLatest();
  };

  const loadHistory = async () => {
    historyPending = true;
    sendButton.disabled = true;
    messageInput.disabled = true;

    try {
      const data = await requestJson(emetChatDialog.dataset.historyUrl, { method: 'GET' }, 12000);
      renderHistory(data.messages);
      hideAlert();
    } catch (error) {
      showAlert(error.status === 503
        ? 'L’assistant ÉMET est indisponible pour le moment. Vous pouvez utiliser le formulaire de projet pour joindre l’équipe.'
        : 'Nous n’avons pas pu retrouver cet échange. Vous pouvez réessayer ou utiliser le formulaire de projet.', false);
    } finally {
      historyPending = false;
      sendButton.disabled = messagePending || conversationLimitReached;
      messageInput.disabled = conversationLimitReached;
      if (emetChatDialog.open && conversation.hidden === false && window.matchMedia('(min-width: 601px)').matches) {
        messageInput.focus();
      }
    }
  };

  document.querySelectorAll('[data-emet-chat-open]').forEach((button) => {
    button.addEventListener('click', () => {
      if (typeof emetChatDialog.showModal !== 'function') {
        window.location.assign(emetChatDialog.dataset.fallbackUrl);
        return;
      }

      lastOpener = button;
      emetChatDialog.showModal();
      document.body.classList.add('emet-chat-open');
      loadHistory();
    });
  });

  emetChatDialog.querySelectorAll('[data-emet-chat-close]').forEach((button) => {
    button.addEventListener('click', () => emetChatDialog.close());
  });

  emetChatDialog.addEventListener('close', () => {
    document.body.classList.remove('emet-chat-open');
    if (!handoffSuccess.hidden) {
      handoffSuccess.hidden = true;
      conversation.hidden = false;
      handoffForm.reset();
      renderHistory([]);
      messageInput.disabled = false;
      sendButton.disabled = false;
    } else {
      handoffForm.hidden = true;
      handoffReview.hidden = true;
      handoffFields.hidden = false;
      reviewOpenButton.hidden = false;
      conversation.hidden = false;
    }
    lastOpener?.focus();
  });

  emetChatDialog.addEventListener('click', (event) => {
    if (event.target === emetChatDialog) {
      emetChatDialog.close();
    }
  });

  messageInput.addEventListener('input', () => {
    messageInput.style.height = 'auto';
    messageInput.style.height = `${Math.min(messageInput.scrollHeight, 150)}px`;
  });

  messageInput.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing && !event.repeat) {
      event.preventDefault();
      composer.requestSubmit();
    }
  });

  composer.addEventListener('submit', async (event) => {
    event.preventDefault();

    if (historyPending || messagePending || conversationLimitReached || !composer.reportValidity()) {
      return;
    }

    const message = messageInput.value.trim();
    if (!message || !aiNoticeInput.checked) {
      messageInput.focus();
      return;
    }

    hideAlert();
    messagePending = true;
    feed.setAttribute('aria-busy', 'true');
    sendButton.disabled = true;
    messageInput.value = '';
    messageInput.style.height = 'auto';
    const pendingMessage = appendMessage('user', message);
    const typing = appendTyping();

    try {
      const data = await requestJson(emetChatDialog.dataset.messageUrl, {
        method: 'POST',
        body: JSON.stringify({ message, ai_notice_accepted: true }),
      }, 35000);

      if (typeof data.reply !== 'string' || !data.reply.trim()) {
        throw new Error('Réponse vide');
      }

      typing.remove();
      appendMessage('assistant', data.reply.trim());
      window.emetTrackEvent?.('assistant_response', { response_type: 'answer' });
      handoffPrompt.hidden = data.handoff_available !== true;
      if (emetChatDialog.open) messageInput.focus();
    } catch (error) {
      typing.remove();
      if (error.code === 'assistant_unavailable' && error.status === 503) {
        handoffPrompt.hidden = false;
        showAlert(messageError(error), false);
      } else if (error.code === 'conversation_limit') {
        pendingMessage.remove();
        handoffPrompt.hidden = false;
        conversationLimitReached = true;
        showAlert(messageError(error), false);
      } else {
        pendingMessage.remove();
        messageInput.value = message;
        messageInput.dispatchEvent(new Event('input'));
        showAlert(messageError(error), error.status !== 419);
        if (emetChatDialog.open) messageInput.focus();
      }
    } finally {
      messagePending = false;
      feed.removeAttribute('aria-busy');
      sendButton.disabled = conversationLimitReached;
      messageInput.disabled = conversationLimitReached;
    }
  });

  retryButton.addEventListener('click', () => composer.requestSubmit());

  emetChatDialog.querySelector('[data-emet-chat-handoff-open]').addEventListener('click', () => {
    conversation.hidden = true;
    handoffForm.hidden = false;
    handoffFields.hidden = false;
    handoffReview.hidden = true;
    reviewOpenButton.hidden = false;
    handoffForm.querySelector('[name="name"]').focus();
  });

  emetChatDialog.querySelector('[data-emet-chat-handoff-back]').addEventListener('click', () => {
    handoffForm.hidden = true;
    conversation.hidden = false;
    messageInput.focus();
  });

  contactPreference.addEventListener('change', () => {
    const phoneRequired = contactPreference.value === 'Appel';
    phoneInput.required = phoneRequired;
    phoneHint.textContent = phoneRequired ? 'obligatoire pour un appel' : 'facultatif';
  });

  const populateHandoffReview = () => {
    handoffForm.querySelector('[data-emet-chat-review-name]').textContent = handoffForm.querySelector('[name="name"]').value.trim();
    handoffForm.querySelector('[data-emet-chat-review-email]').textContent = handoffForm.querySelector('[name="email"]').value.trim();
    handoffForm.querySelector('[data-emet-chat-review-company]').textContent = handoffForm.querySelector('[name="company_name"]').value.trim() || 'Non renseignée';
    const preferredContact = contactPreference.value === 'Appel'
      ? `Appel${phoneInput.value.trim() ? ` · ${phoneInput.value.trim()}` : ''}`
      : 'Email';
    handoffForm.querySelector('[data-emet-chat-review-contact]').textContent = preferredContact;
    const questions = [...messagesContainer.querySelectorAll('.emet-chat-message-user .emet-chat-message-content p')]
      .map((message) => message.textContent.trim())
      .filter(Boolean);
    const fullSummary = questions.join('\n\n');
    const preview = fullSummary.length > 1400 ? `${fullSummary.slice(0, 1397).trimEnd()}…` : fullSummary;
    handoffForm.querySelector('[data-emet-chat-review-summary-text]').textContent = preview || 'Votre conversation complète sera jointe à la demande.';
  };

  const openHandoffReview = () => {
    if (!handoffForm.reportValidity()) return;
    populateHandoffReview();
    handoffFields.hidden = true;
    reviewOpenButton.hidden = true;
    handoffReview.hidden = false;
    handoffForm.querySelector('[data-emet-chat-review-title]').focus();
  };

  reviewOpenButton.addEventListener('click', openHandoffReview);

  reviewEditButton.addEventListener('click', () => {
    handoffReview.hidden = true;
    handoffFields.hidden = false;
    reviewOpenButton.hidden = false;
    handoffForm.querySelector('[name="name"]').focus();
  });

  const submitHandoff = async () => {
    if (handoffPending) return;
    handoffPending = true;
    handoffError.hidden = true;
    handoffConfirmButton.disabled = true;

    try {
      const data = await requestJson(emetChatDialog.dataset.handoffUrl, {
        method: 'POST',
        body: JSON.stringify({
          name: handoffForm.querySelector('[name="name"]').value.trim(),
          email: handoffForm.querySelector('[name="email"]').value.trim(),
          phone: phoneInput.value.trim() || null,
          company_name: handoffForm.querySelector('[name="company_name"]').value.trim() || null,
          website: handoffForm.querySelector('[name="website"]').value.trim(),
          preferred_contact: contactPreference.value,
          consent_contact: true,
        }),
      }, 45000);

      handoffForm.hidden = true;
      handoffSuccess.hidden = false;
      handoffSuccessMessage.textContent = data.message ?? 'Votre demande et votre échange ont été enregistrés. L’équipe pourra vous répondre selon le mode de contact choisi.';
      window.emetTrackSuccessfulLead?.('assistant');
      handoffSuccess.querySelector('h2').focus();
    } catch (error) {
      handoffError.textContent = error.code === 'conversation_empty'
        ? 'Cet échange n’est plus disponible. Posez une nouvelle question ou utilisez le formulaire de projet.'
        : error.status === 429
          ? 'Trop de demandes rapprochées. Attendez un moment avant de réessayer.'
          : 'Votre demande n’a pas été enregistrée. Réessayez ou utilisez le formulaire de projet.';
      handoffError.hidden = false;
    } finally {
      handoffPending = false;
      handoffConfirmButton.disabled = false;
    }
  };

  handoffConfirmButton.addEventListener('click', submitHandoff);
  handoffForm.addEventListener('submit', (event) => {
    event.preventDefault();
    if (handoffReview.hidden) {
      openHandoffReview();
    } else {
      submitHandoff();
    }
  });
}
