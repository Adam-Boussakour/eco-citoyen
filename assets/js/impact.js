document.querySelectorAll('.eco-quiz').forEach((quiz) => {
  const form = quiz.querySelector('form');
  const questions = [...form.querySelectorAll('[data-eco-question]')];
  const total = questions.length;
  const progress = quiz.querySelector('progress');
  const step = quiz.querySelector('[data-eco-quiz-step]');
  const percent = quiz.querySelector('[data-eco-quiz-percent]');
  let current = 0;

  function showQuestion(index, focus = true) {
    current = index;
    questions.forEach((question, position) => {
      const active = position === current;
      question.hidden = !active;
      question.disabled = !active;
    });

    const activeQuestion = questions[current];
    const number = current + 1;
    const topic = activeQuestion.dataset.ecoTheme;
    progress.max = total;
    progress.value = number;
    step.textContent = `Question ${number} sur ${total}${topic ? ` · ${topic}` : ''}`;
    percent.textContent = `${Math.round((number / total) * 100)} %`;

    const submit = activeQuestion.querySelector('button[type="submit"]');
    submit.textContent = number === total ? 'Voir mon bilan' : 'Valider ma réponse';
    quiz.querySelectorAll('[data-eco-conseil]').forEach((tip) => {
      tip.hidden = tip.dataset.ecoConseil !== activeQuestion.dataset.ecoQuestion;
    });

    if (focus) {
      activeQuestion.querySelector('legend').focus();
    }
  }

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    if (current + 1 < total) {
      showQuestion(current + 1);
      return;
    }

    window.location.assign(form.dataset.ecoBilanUrl);
  });

  form.querySelectorAll('[data-eco-quiz-back]').forEach((button) => {
    button.addEventListener('click', () => showQuestion(current - 1));
  });
  showQuestion(0, false);
});
