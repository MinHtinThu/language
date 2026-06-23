<?php
include 'sessionSecure.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Q&A Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
  <script src="https://kit.fontawesome.com/e34dae2732.js" crossorigin="anonymous"></script>
  <script src='../js/jquery-3.7.1.js'></script>
  <style>
    :root {
      --primary-color: #0d6efd;
      --success-color: #198754;
      --danger-color: #dc3545;
      --warning-bg: #fff3cd;
      --card-shadow: 0 2px 4px rgba(0,0,0,0.05);
      --hover-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    body {
      background-color: #f8f9fa;
    }

    .question-card {
      min-height: 280px;
      background: white;
      border: none;
      border-radius: 1rem;
      box-shadow: var(--card-shadow);
      transition: transform 0.2s, box-shadow 0.2s;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .question-card .card-body {
      padding: 1.5rem;
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .question-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--hover-shadow);
    }

    .question-card.answered {
      border-left: 4px solid var(--success-color);
    }

    .question-card.unanswered {
      border-left: 4px solid var(--danger-color);
    }

    .question-card.high-votes {
      background-color: var(--warning-bg);
    }

    .module-badge {
      font-size: 0.75rem;
      padding: 0.35rem 0.65rem;
      border-radius: 2rem;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .question-content {
      flex: 1;
      font-size: 0.95rem;
      line-height: 1.5;
      color: #2c3e50;
    }

    .answer-box {
      background-color: #f8f9fa;
      border-radius: 0.75rem;
      padding: 1rem;
      margin-top: 1rem;
      font-size: 0.9rem;
      color: #495057;
    }

    .filters-wrapper {
      background: white;
      border-radius: 1rem;
      padding: 1.5rem;
      box-shadow: var(--card-shadow);
      margin-bottom: 2rem;
    }

    .floating-button {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      width: 3.5rem;
      height: 3.5rem;
      border-radius: 50%;
      background: var(--primary-color);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(13,110,253,0.25);
      border: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .floating-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(13,110,253,0.35);
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm sticky-top">
    <div class="container-fluid px-4">
      <a class="navbar-brand fw-bold text-primary" href="#"><i class="fas fa-comments me-2"></i>Q&A Dashboard</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link active" href="#">Questions</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Modules</a></li>
        </ul>
        <div class="d-flex align-items-center gap-3">
          <span class="text-muted small">Welcome, <?php echo $_SESSION['username']; ?></span>
          <a href="logout.php" class="btn btn-outline-primary btn-sm">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    <div class="filters-wrapper">
      <h5 class="mb-3">Filter Questions</h5>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Filter by Module</label>
          <select class="form-select shadow-sm" id="moduleSelectFilter">
            <option value="All" selected>All Modules</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Filter by Status</label>
          <select class="form-select shadow-sm" id="answerFilter">
            <option value="0" selected>All Questions</option>
            <option value="1">Unanswered</option>
            <option value="2">Answered</option>
          </select>
        </div>
      </div>
    </div>

    <div id="questionSection" class="row g-4">
      <!-- Questions will be loaded dynamically -->
    </div>

    <button class="floating-button" data-bs-toggle="modal" data-bs-target="#submitQModal">
      <i class="fas fa-plus"></i>
    </button>
  </div>

  <!-- Submit Question Modal -->
  <div class="modal fade" id="submitQModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 border-0">
        <div class="modal-header">
          <h5 class="modal-title">Ask a Question</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Select Module</label>
            <select class="form-select" id="moduleSelect">
              <option selected>Select Module</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Your Question</label>
            <textarea class="form-select" id="question" rows="4" placeholder="Type your question here..."></textarea>
          </div>
          <div id="errorMsg" class="text-danger small"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="submitQuestionBtn">Submit Question</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Question Modal -->
  <div class="modal fade" id="editQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 border-0">
        <div class="modal-header">
          <h5 class="modal-title">Edit Question</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editQuestionID">
          <div class="mb-3">
            <label class="form-label fw-semibold">Module</label>
            <input type="text" class="form-control bg-light" id="editQuestionModule" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Question</label>
            <textarea class="form-control" id="editQuestionText" rows="4" placeholder="Update your question"></textarea>
          </div>
          <div id="editErrorMsg" class="text-danger small"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="saveEditQuestionBtn">Save Changes</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    $(document).ready(function() {
      // Update Module Names
      $.ajax({
        method: 'GET',
        url: '../data/modules.json',
        dataType: 'json'
      })
      .done(function(response) {
        var options = "";
        $.each(response.modules, function(index, module) {
          options += "<option value='" + module.code + "'>" + module.name + "</option>";
        })
        $('#moduleSelect').append(options);
        $('#moduleSelectFilter').append(options);
      })
  
      // View All Questions
      let allQuestions = [];
      let votedQuestion = [];
      $.ajax({
        method: 'GET',
        url: '../app/viewQ.php',
        dataType: 'json'
      })
      .done(function(response) {
        allQuestions = response.Questions;
        votedQuestion = response.Votes;
        displayQuestions(allQuestions, votedQuestion);
      })
  
      // Filter handlers
      $('#moduleSelectFilter').change(applyFilters)
      $('#answerFilter').change(applyFilters)
  
      // Update displayQuestions function
      function displayQuestions(questions, votedQuestion) {
        var output = "";
        
        if (questions.length === 0) {
          output = `
            <div class="col-12 text-center py-5">
              <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
              <h5 class="mb-2">No Questions Found</h5>
              <p class="text-muted">Be the first to ask a question!</p>
            </div>
          `;
        } else {
          questions.forEach(function(question) {
            let disabled = votedQuestion.includes(String(question.questionID)) ? "disabled" : "";
            const canEdit = question.answer === "" && question.username === '<?php echo $_SESSION["username"]; ?>';
            
            const editButton = canEdit ? 
              `<button class='btn btn-sm btn-outline-secondary edit-question-btn' data-key='${question.questionID}' data-question='${question.question}' data-module='${question.moduleCode}'>
                <i class='fas fa-edit me-1'></i>Edit
              </button>` : '';
            
            const deleteButton = canEdit ? 
              `<button class='btn btn-sm btn-outline-danger delete-question-btn' data-key='${question.questionID}'>
                <i class='fas fa-trash me-1'></i>Delete
              </button>` : '';
          
            output += `
              <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-4">
                <div class="card h-100 question-card ${question.answer ? 'answered' : 'unanswered'} ${question.totalVote >= 5 ? 'high-votes' : ''}">
                  <div class="card-body d-flex flex-column p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <span class="fw-semibold text-dark">
                        <i class="fas fa-user-circle me-2"></i>${question.username}
                      </span>
                      <span class="badge bg-light text-primary module-badge">${question.moduleCode}</span>
                    </div>
                    <p class="question-content mb-3">${question.question}</p>
                    ${question.answer ? `
                      <div class="answer-box">
                        <i class="fas fa-comment-dots text-primary me-2"></i>${question.answer}
                      </div>
                    ` : ''}
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                      <div class="d-flex align-items-center">
                        <button class='btn btn-sm btn-outline-primary me-2 voteBtn' data-key='${question.questionID}' ${disabled}>
                          <i class="fas fa-thumbs-up me-1"></i>Vote
                        </button>
                        <span class="text-primary fw-medium">${question.totalVote}</span>
                      </div>
                      <div class="d-flex gap-2">
                        ${editButton}
                        ${deleteButton}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            `;
          });
        }
        
        $('#questionSection').html(output);
      }
  
      function applyFilters() {
        let filteredQuestions = allQuestions;
        const moduleOption = $('#moduleSelectFilter').val();
        if (moduleOption !== "All") {
          filteredQuestions = filteredQuestions.filter(question => question.moduleCode === moduleOption);
        }
        const answerOption = $('#answerFilter').val();
        if (answerOption == "1") {
          filteredQuestions = filteredQuestions.filter(question => question.answer === "");
        } else if (answerOption == "2") {
          filteredQuestions = filteredQuestions.filter(question => question.answer !== "");
        }
        displayQuestions(filteredQuestions, votedQuestion);
      }
  
      // Submit Question
      $('#submitQuestionBtn').click(function() {
        var question = $('#question').val();
        var module = $('#moduleSelect').val();
        $.ajax({
          method: 'POST',
          url: 'submitQ.php',
          data: {
            question: question,
            module: module
          },
        })
        .done(function(response) {
          if (response == 'success') {
            $('#submitQModal').modal('toggle');
            window.location.href = window.location.pathname;
          } else
            $('#errorMsg').html(response);
        })
      })
  
      // Vote Question
      $(document).on("click", ".voteBtn", function() {
        const key = $(this).data('key');
        const button = $(this);
        $.ajax({
          method: "POST",
          url: "submitVote.php",
          data: {
            questionID: key
          }
        })
        .done(function(response) {
          if (response == 'success') {
            button.prop('disabled', true);
            window.location.href = window.location.pathname;
          } else
            alert(response);
        })
      });
  
      // Edit Question
      $(document).on('click', '.edit-question-btn', function() {
        const questionID = $(this).data('key');
        const questionText = $(this).data('question');
        const moduleCode = $(this).data('module');
  
        $('#editQuestionID').val(questionID);
        $('#editQuestionModule').val(moduleCode);
        $('#editQuestionText').val(questionText);
        $('#editErrorMsg').empty();
  
        $('#editQuestionModal').modal('show');
      });
  
      $('#saveEditQuestionBtn').click(function() {
        const questionID = $('#editQuestionID').val();
        const newQuestionText = $('#editQuestionText').val().trim();
  
        if (!newQuestionText) {
          $('#editErrorMsg').text('Please enter a question');
          return;
        }
  
        $.ajax({
          method: 'POST',
          url: 'editQuestion.php',
          data: {
            questionID: questionID,
            question: newQuestionText
          }
        }).done(function(response) {
          if (response === 'success') {
            $('#editQuestionModal').modal('hide');
            window.location.href = window.location.pathname;
          } else {
            $('#editErrorMsg').text(response);
          }
        }).fail(function() {
          $('#editErrorMsg').text('An error occurred while saving your changes');
        });
      });
  
      // Delete Question
      $(document).on('click', '.delete-question-btn', function() {
        const questionID = $(this).data('key');
        
        if (confirm('Are you sure you want to delete this question?')) {
          $.ajax({
            method: 'POST',
            url: 'deleteQuestion.php',
            data: {
              questionID: questionID
            }
          }).done(function(response) {
            if (response === 'success') {
              window.location.href = window.location.pathname;
            } else {
              alert(response);
            }
          }).fail(function() {
            alert('An error occurred while deleting the question');
          });
        }
      });
  
    });
    </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>