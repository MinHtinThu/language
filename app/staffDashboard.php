<?php
include 'sessionSecure.php';
// Check if user is staff
if ($_SESSION['role'] !== 'staff') {
  header('Location: ../login.html');
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Staff Dashboard - Q&A Management</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous" />
  <script src="https://kit.fontawesome.com/e34dae2732.js" crossorigin="anonymous"></script>
  <script src='../js/jquery-3.7.1.js'></script>
  <style>
    .stats-card {
      background-color: #f8f9fa;
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 20px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .stats-number {
      font-size: 2rem;
      font-weight: bold;
      color: #212529;
    }
    .stats-label {
      color: #6c757d;
    }
    .question-card {
      min-height: 280px;
      display: flex;
      flex-direction: column;
    }
    .answered {
      border-start: 3px solid #198754;
    }
    .unanswered {
      border-start: 3px solid #dc3545;
    }
    .high-votes {
      background-color: var(--bs-warning-bg-subtle);
    }
    .answer-box {
      font-size: 0.9rem;
      line-height: 1.5;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm sticky-top">
    <div class="container-fluid px-4">
      <a class="navbar-brand fw-bold text-primary" href="#">
        <i class="fas fa-chalkboard-teacher me-2"></i>Staff Q&A Dashboard
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#modules-section">Modules</a></li>
          <li class="nav-item"><a class="nav-link" href="#questions-section">Questions</a></li>
          <li class="nav-item"><a class="nav-link" href="#analytics-section">Analytics</a></li>
        </ul>
        <div class="d-flex align-items-center gap-3">
          <span class="text-muted small">Welcome, <?php echo $_SESSION['username']; ?></span>
          <a href="logout.php" class="btn btn-outline-primary btn-sm">Logout</a>
        </div>
      </div>
    </div>
  </nav>
  
  <div class="container mt-4">
    <!-- Dashboard Overview -->
    <div class="row mb-4">
      <div class="col-md-3">
        <div class="stats-card text-center">
          <div class="stats-number" id="total-questions">0</div>
          <div class="stats-label">Total Questions</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card text-center">
          <div class="stats-number" id="unanswered-questions">0</div>
          <div class="stats-label">Unanswered Questions</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card text-center">
          <div class="stats-number" id="total-votes">0</div>
          <div class="stats-label">Total Votes</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card text-center">
          <div class="stats-number" id="total-modules">0</div>
          <div class="stats-label">Active Modules</div>
        </div>
      </div>
    </div>
    
    <!-- Modules Management Section -->
    <div id="modules-section" class="mb-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Module Management</h2>
        <div class="btn-group" role="group">
          <button type="button" class="btn btn-outline-primary" id="refresh-modules">
            <i class="fas fa-sync-alt"></i> Refresh
          </button>
          <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#addModuleModal">
            <i class="fas fa-plus"></i> Add Module
          </button>
        </div>
      </div>
      
      <!-- Modules List -->
      <div class="card">
        <div class="card-body">
          <table class="table table-hover" id="modules-table">
            <thead>
              <tr>
                <th>Code</th>
                <th>Module Name</th>
                <th>Tutor</th>
                <th>Total Questions</th>
                <th>Unanswered Questions</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Modules will be loaded dynamically -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
    
    <!-- Questions Management Section -->
    <div id="questions-section" class="mb-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Question Management</h2>
        <div class="btn-group" role="group">
          <button type="button" class="btn btn-outline-primary" id="refresh-questions">
            <i class="fas fa-sync-alt"></i> Refresh
          </button>
        </div>
      </div>
      
      <!-- Filters -->
      <div class="row mb-4">
        <div class="col-md-4">
          <label for="moduleSelectFilter" class="form-label">Filter by Module:</label>
          <select class="form-select" id="moduleSelectFilter">
            <option value="All" selected>All Modules</option>
            <!-- Modules will be loaded dynamically -->
          </select>
        </div>
        <div class="col-md-4">
          <label for="answerFilter" class="form-label">Filter by Status:</label>
          <select class="form-select" id="answerFilter">
            <option value="0" selected>All Questions</option>
            <option value="1">Unanswered Questions</option>
            <option value="2">Answered Questions</option>
          </select>
        </div>
        <div class="col-md-4">
          <label for="sortFilter" class="form-label">Sort by:</label>
          <select class="form-select" id="sortFilter">
            <option value="newest" selected>Newest</option>
            <option value="oldest">Oldest</option>
            <option value="most-votes">Most Votes</option>
          </select>
        </div>
      </div>
      
      <!-- Questions List -->
      <div class="container-fluid px-4">
        <div id="questionsList" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
          <!-- Questions will be loaded dynamically in responsive grid -->
        </div>
      </div>
    </div>
    
    <!-- Analytics Section -->
    <div id="analytics-section" class="mb-5">
      <h2 class="mb-4">Analytics</h2>
      <div class="row">
        <div class="col-md-6 mb-4">
          <div class="card">
            <div class="card-header">
              Questions by Module
            </div>
            <div class="card-body">
              <div id="questions-by-module-chart">
                <table class="table" id="module-question-table">
                  <thead>
                    <tr>
                      <th>Module</th>
                      <th>Questions</th>
                      <th>Answered</th>
                      <th>Unanswered</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Data will be loaded dynamically -->
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="card">
            <div class="card-header">
              Student Activity
            </div>
            <div class="card-body">
              <div id="student-activity-chart">
                <table class="table" id="student-activity-table">
                  <thead>
                    <tr>
                      <th>Student</th>
                      <th>Questions</th>
                      <th>Votes</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Data will be loaded dynamically -->
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Answer Question Modal -->
  <div class="modal fade" id="answerModal" tabindex="-1" aria-labelledby="answerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="answerModalLabel">Answer Question</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <h6>Question:</h6>
            <p id="modal-question-text" class="p-2 bg-light rounded"></p>
            <div class="d-flex justify-content-between">
              <small id="modal-question-module" class="text-muted"></small>
              <small id="modal-question-student" class="text-muted"></small>
            </div>
          </div>
          <div class="mb-3">
            <label for="answerText" class="form-label">Your Answer:</label>
            <textarea class="form-control" id="answerText" rows="5" placeholder="Type your answer here..."></textarea>
          </div>
          <input type="hidden" id="questionIdToAnswer" value="">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="submitAnswerBtn">Submit Answer</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Module Modal -->
  <div class="modal fade" id="addModuleModal" tabindex="-1" aria-labelledby="addModuleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addModuleModalLabel">Add New Module</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="moduleCode" class="form-label">Module Code</label>
            <input type="text" class="form-control" id="moduleCode" placeholder="e.g., CS101">
          </div>
          <div class="mb-3">
            <label for="moduleName" class="form-label">Module Name</label>
            <input type="text" class="form-control" id="moduleName" placeholder="e.g., Introduction to Programming">
          </div>
          <!-- Tutor field removed - will be automatically set to logged-in user -->
          <p class="text-muted small">Note: You (<?php echo $_SESSION['username']; ?>) will be automatically assigned as the tutor for this module.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="saveModuleBtn">Save Module</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Module Modal -->
  <div class="modal fade" id="editModuleModal" tabindex="-1" aria-labelledby="editModuleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModuleModalLabel">Edit Module</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="editModuleCode" class="form-label">Module Code</label>
            <input type="text" class="form-control" id="editModuleCode" placeholder="e.g., CS101" readonly>
          </div>
          <div class="mb-3">
            <label for="editModuleName" class="form-label">Module Name</label>
            <input type="text" class="form-control" id="editModuleName" placeholder="e.g., Introduction to Programming">
          </div>
          <div class="mb-3">
            <label for="editModuleTutor" class="form-label">Module Tutor</label>
            <input type="text" class="form-control" id="editModuleTutor" placeholder="e.g., John Smith" readonly>
            <small class="text-muted">The tutor assignment cannot be changed.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="updateModuleBtn">Update Module</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    $(document).ready(function() {
      // Global variables to store data
      let allQuestions = [];
      let moduleData = [];
      
      // Load all modules first
      $.ajax({
        url: '../data/modules.json',
        method: 'GET',
        dataType: 'json',
        cache: false,
        success: function(response) {
          if (response && response.modules) {
            console.log("Initial modules load:", response.modules.length, "modules");
            moduleData = response.modules;
            
            // Immediately display modules in the table
            populateModulesTable(moduleData);
            updateModuleDropdown(moduleData);
            updateModuleCount(moduleData.length);
            
            // Then load questions
            loadDashboardData();
          }
        },
        error: function(jqXHR, textStatus, errorThrown) {
          console.error("Error loading modules:", textStatus, errorThrown);
        }
      });
      
      // Function to load all dashboard data
      function loadDashboardData() {
        // Load questions only - modules are already loaded
        $.ajax({
          method: 'GET',
          url: '../app/viewQ.php',
          dataType: 'json'
        }).done(function(response) {
          if (response && response.Questions) {
            allQuestions = response.Questions;
            
            // Update dashboard stats
            updateDashboardStats(allQuestions);
            
            // Display questions
            displayQuestions(allQuestions);
            
            // Update analytics
            updateAnalytics(allQuestions);
            
            // Update modules table with question counts - modules are already displayed
            populateModulesTable(moduleData);
          } else {
            console.error("Invalid questions data format:", response);
          }
        }).fail(function(jqXHR, textStatus, errorThrown) {
          console.error("Error loading questions:", textStatus, errorThrown);
        });
      }
      
      // Update module dropdown
      function updateModuleDropdown(modules) {
        // Clear existing options except the default "All" option
        $('#moduleSelectFilter').find('option:not(:first)').remove();
        
        console.log("Updating module dropdown with", modules.length, "modules");
        
        var options = "";
        $.each(modules, function(index, module) {
          options += "<option value='" + module.code + "'>" + module.name + "</option>";
        });
        $('#moduleSelectFilter').append(options);
      }
      
      // Update dashboard stats
      function updateDashboardStats(questions) {
        const totalQuestions = questions.length;
        const unansweredCount = questions.filter(q => q.answer === "").length;
        const totalVotes = questions.reduce((sum, q) => sum + parseInt(q.totalVote || 0), 0);
        
        $('#total-questions').text(totalQuestions);
        $('#unanswered-questions').text(unansweredCount);
        $('#total-votes').text(totalVotes);
      }
      
      // Update module count
      function updateModuleCount(count) {
        $('#total-modules').text(count);
      }
      
      // Display questions
      function displayQuestions(questions) {
        if (questions.length === 0) {
          $('#questionsList').html('<div class="alert alert-info">No questions found.</div>');
          return;
        }
        
        let html = '';
        
        $.each(questions, function(index, question) {
          const isAnswered = question.answer !== "";
          const cardClass = isAnswered ? 'answered' : 'unanswered';
          const highVotes = parseInt(question.totalVote) >= 3 ? 'high-votes' : '';
          
          html += `
            <div class="col">
              <div class="card question-card ${cardClass} ${highVotes} h-100">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <span class="badge bg-${isAnswered ? 'success' : 'danger'} me-2">
                    ${isAnswered ? 'Answered' : 'Unanswered'}
                  </span>
                  <span class="badge bg-secondary me-2">${question.moduleCode}</span>
                </div>
                <div>
                  <span class="me-3"><i class="fas fa-user"></i> ${question.username}</span>
                  <span><i class="fas fa-thumbs-up"></i> ${question.totalVote}</span>
                </div>
              </div>
              <div class="card-body">
                <h5 class="card-title">${question.question}</h5>
                ${isAnswered ? `<div class="card-text mt-3 p-3 bg-light rounded"><strong>Answer:</strong> ${question.answer}</div>` : ''}
              </div>
              <div class="card-footer d-flex justify-content-end">
                ${!isAnswered ? 
                  `<button type="button" class="btn btn-primary btn-sm answer-btn" 
                   data-question-id="${question.questionID}" 
                   data-question-text="${question.question}" 
                   data-question-module="${question.moduleCode}"
                   data-question-username="${question.username}">
                   <i class="fas fa-reply"></i> Answer
                  </button>` : 
                  `<button type="button" class="btn btn-outline-primary btn-sm edit-answer-btn" 
                   data-question-id="${question.questionID}" 
                   data-question-text="${question.question}" 
                   data-question-module="${question.moduleCode}"
                   data-question-username="${question.username}"
                   data-answer="${question.answer}">
                   <i class="fas fa-edit"></i> Edit Answer
                  </button>`
                }
              </div>
              </div>
            </div>
          `;
        });
        
        $('#questionsList').html(html);
      }
      
      // Update analytics
      function updateAnalytics(questions) {
        // Questions by module
        const moduleStats = {};
        moduleData.forEach(module => {
          moduleStats[module.code] = {
            name: module.name,
            total: 0,
            answered: 0,
            unanswered: 0
          };
        });
        
        questions.forEach(question => {
          if (moduleStats[question.moduleCode]) {
            moduleStats[question.moduleCode].total++;
            if (question.answer === "") {
              moduleStats[question.moduleCode].unanswered++;
            } else {
              moduleStats[question.moduleCode].answered++;
            }
          }
        });
        
        let moduleTableHtml = '';
        Object.values(moduleStats).forEach(stat => {
          moduleTableHtml += `
            <tr>
              <td>${stat.name}</td>
              <td>${stat.total}</td>
              <td>${stat.answered}</td>
              <td>${stat.unanswered}</td>
            </tr>
          `;
        });
        
        $('#module-question-table tbody').html(moduleTableHtml);
        
        // Student activity
        const studentStats = {};
        questions.forEach(question => {
          if (!studentStats[question.username]) {
            studentStats[question.username] = {
              questions: 0,
              votes: 0
            };
          }
          studentStats[question.username].questions++;
          studentStats[question.username].votes += parseInt(question.totalVote || 0);
        });
        
        let studentTableHtml = '';
        Object.entries(studentStats).forEach(([username, stats]) => {
          studentTableHtml += `
            <tr>
              <td>${username}</td>
              <td>${stats.questions}</td>
              <td>${stats.votes}</td>
            </tr>
          `;
        });
        
        $('#student-activity-table tbody').html(studentTableHtml);
      }
      
      // Populate modules table
      function populateModulesTable(modules) {
        console.log("Populating modules table with", modules.length, "modules");
        
        let html = '';
        
        if (modules.length === 0) {
          html = '<tr><td colspan="6" class="text-center">No modules found</td></tr>';
        } else {
          // Get current user's username for permission checks
          const currentUser = '<?php echo $_SESSION['username']; ?>';
          
          modules.forEach(module => {
            // Count questions for this module
            const moduleQuestions = allQuestions.filter(q => q.moduleCode === module.code);
            const totalQuestions = moduleQuestions.length;
            const unansweredQuestions = moduleQuestions.filter(q => q.answer === "").length;
            
            // Get tutor name (default to "Not assigned" if not present)
            const tutorName = module.tutor || "Not assigned";
            
            // Determine if current user can edit this module (only if they are the tutor)
            const canEdit = module.tutor === currentUser;
            
            html += `
              <tr>
                <td>${module.code}</td>
                <td>${module.name}</td>
                <td>${tutorName}</td>
                <td>${totalQuestions}</td>
                <td>${unansweredQuestions}</td>
                <td>
                  ${canEdit ? 
                    `<button class="btn btn-sm btn-outline-primary edit-module-btn" data-code="${module.code}" data-name="${module.name}" data-tutor="${module.tutor || ''}">
                      <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-outline-danger delete-module-btn" data-code="${module.code}" data-name="${module.name}" title="Delete module">
                      <i class="fas fa-trash"></i> Delete
                    </button>` : 
                    `<button class="btn btn-sm btn-outline-secondary" disabled title="You can only edit your own modules">
                      <i class="fas fa-lock"></i> Edit
                    </button>`
                  }
                </td>
              </tr>
            `;
          });
        }
        
        $('#modules-table tbody').html(html);
      }
      
      // Event listeners
      $('#refresh-questions').click(function() {
        loadDashboardData();
      });
      
      // Filter change handlers
      $('#moduleSelectFilter, #answerFilter, #sortFilter').change(function() {
        applyFilters();
      });
      
      // Apply filters
      function applyFilters() {
        let filteredQuestions = [...allQuestions];
        
        // Module filter
        const moduleFilter = $('#moduleSelectFilter').val();
        if (moduleFilter !== "All") {
          filteredQuestions = filteredQuestions.filter(q => q.moduleCode === moduleFilter);
        }
        
        // Answer status filter
        const answerFilter = $('#answerFilter').val();
        if (answerFilter === "1") {
          filteredQuestions = filteredQuestions.filter(q => q.answer === "");
        } else if (answerFilter === "2") {
          filteredQuestions = filteredQuestions.filter(q => q.answer !== "");
        }
        
        // Sort
        const sortFilter = $('#sortFilter').val();
        if (sortFilter === "newest") {
          // Assuming questionID is sequential and higher means newer
          filteredQuestions.sort((a, b) => parseInt(b.questionID) - parseInt(a.questionID));
        } else if (sortFilter === "oldest") {
          filteredQuestions.sort((a, b) => parseInt(a.questionID) - parseInt(b.questionID));
        } else if (sortFilter === "most-votes") {
          filteredQuestions.sort((a, b) => parseInt(b.totalVote || 0) - parseInt(a.totalVote || 0));
        }
        
        displayQuestions(filteredQuestions);
      }
      
      // Handle answer button clicks
      $(document).on('click', '.answer-btn, .edit-answer-btn', function() {
        const questionId = $(this).data('question-id');
        const questionText = $(this).data('question-text');
        const questionModule = $(this).data('question-module');
        const questionUsername = $(this).data('question-username');
        const existingAnswer = $(this).data('answer') || '';
        
        $('#modal-question-text').text(questionText);
        $('#modal-question-module').text(`Module: ${questionModule}`);
        $('#modal-question-student').text(`Asked by: ${questionUsername}`);
        $('#questionIdToAnswer').val(questionId);
        $('#answerText').val(existingAnswer);
        
        $('#answerModal').modal('show');
      });
      
      // Submit answer
      $('#submitAnswerBtn').click(function() {
        const questionId = $('#questionIdToAnswer').val();
        const answerText = $('#answerText').val();
        
        if (!answerText.trim()) {
          alert('Please enter an answer.');
          return;
        }
        
        $.ajax({
          method: 'POST',
          url: 'submitAnswer.php',
          data: {
            questionId: questionId,
            answer: answerText
          },
          dataType: 'json'
        }).done(function(response) {
          if (response.status === true) {
            $('#answerModal').modal('hide');
            loadDashboardData(); // Refresh data
          } else {
            alert('Error: ' + response.message);
          }
        }).fail(function() {
          alert('An error occurred while submitting the answer.');
        });
      });
      
      // Module Management Functions
      
      // Refresh modules table
      $('#refresh-modules').click(function() {
        loadModulesTable();
      });
      
      // Handle edit module button clicks
      $(document).on('click', '.edit-module-btn', function() {
        const moduleCode = $(this).data('code');
        const moduleName = $(this).data('name');
        const moduleTutor = $(this).data('tutor');
        
        $('#editModuleCode').val(moduleCode);
        $('#editModuleName').val(moduleName);
        $('#editModuleTutor').val(moduleTutor);
        
        $('#editModuleModal').modal('show');
      });
      
      // Save new module
      $('#saveModuleBtn').click(function() {
        const moduleCode = $('#moduleCode').val().trim();
        const moduleName = $('#moduleName').val().trim();
        // Use the logged-in username as tutor
        const moduleTutor = '<?php echo $_SESSION['username']; ?>';
        
        if (!moduleCode || !moduleName) {
          alert('Please fill in required fields (code and name)');
          return;
        }
        
        console.log('Adding module:', { code: moduleCode, name: moduleName, tutor: moduleTutor });
        
        $.ajax({
          method: 'POST',
          url: 'manageModule.php',
          data: {
            action: 'add',
            code: moduleCode,
            name: moduleName,
            tutor: moduleTutor
          },
          dataType: 'json'
        }).done(function(response) {
          console.log('Add module response:', response);
          if (response.status === true) {
            // First hide the modal and clear the form
            $('#addModuleModal').modal('hide');
            $('#moduleCode').val('');
            $('#moduleName').val('');
            
            // Create the new module object
            const newModule = {
              code: moduleCode,
              name: moduleName,
              tutor: moduleTutor
            };
            
            // Add it to our moduleData array
            moduleData.push(newModule);
            
            // Update the modules table immediately with the new data
            populateModulesTable(moduleData);
            updateModuleDropdown(moduleData);
            updateModuleCount(moduleData.length);
            
            // Still load full data to ensure everything is in sync
            loadDashboardData();
          } else {
            alert('Error: ' + (response.message || 'Could not add module'));
          }
        }).fail(function(jqXHR, textStatus, errorThrown) {
          console.error('Add module error:', textStatus, errorThrown);
          console.log('Response text:', jqXHR.responseText);
          alert('An error occurred while adding the module. Check console for details.');
        });
      });
      
      // Update module
      $('#updateModuleBtn').click(function() {
        const moduleCode = $('#editModuleCode').val().trim();
        const moduleName = $('#editModuleName').val().trim();
        const moduleTutor = $('#editModuleTutor').val().trim();
        
        if (!moduleCode || !moduleName) {
          alert('Please fill in required fields (code and name)');
          return;
        }
        
        console.log('Updating module:', { code: moduleCode, name: moduleName, tutor: moduleTutor });
        
        $.ajax({
          method: 'POST',
          url: 'manageModule.php',
          data: {
            action: 'update',
            code: moduleCode,
            name: moduleName,
            tutor: moduleTutor
          },
          dataType: 'json'
        }).done(function(response) {
          console.log('Update module response:', response);
          if (response.status === true) {
            // First hide the modal
            $('#editModuleModal').modal('hide');
            
            // Update the moduleData array with the new values
            for (let i = 0; i < moduleData.length; i++) {
              if (moduleData[i].code === moduleCode) {
                moduleData[i].name = moduleName;
                moduleData[i].tutor = moduleTutor;
                break;
              }
            }
            
            // Immediately update the modules table with the updated data
            populateModulesTable(moduleData);
            
            // Update module dropdown in case the name changed
            updateModuleDropdown(moduleData);
            
            // Still load questions data to ensure question counts are correct
            // but we don't need to reload modules from the server
            $.ajax({
              method: 'GET',
              url: '../app/viewQ.php',
              dataType: 'json'
            }).done(function(response) {
              if (response && response.Questions) {
                allQuestions = response.Questions;
                
                // Update dashboard stats
                updateDashboardStats(allQuestions);
                
                // Display questions
                displayQuestions(allQuestions);
                
                // Update analytics
                updateAnalytics(allQuestions);
                
                // Update modules table with question counts
                populateModulesTable(moduleData);
              }
            });
          } else {
            alert('Error: ' + (response.message || 'Could not update module'));
          }
        }).fail(function(jqXHR, textStatus, errorThrown) {
          console.error('Update module error:', textStatus, errorThrown);
          console.log('Response text:', jqXHR.responseText);
          alert('An error occurred while updating the module. Check console for details.');
        });
      });
      
      // Delete module
      $(document).on('click', '.delete-module-btn', function() {
        const moduleCode = $(this).data('code');
        const moduleName = $(this).data('name');
        
        if (confirm(`Are you sure you want to delete the module "${moduleName}"?\n\nThis will also delete all questions associated with this module.`)) {
          $.ajax({
            method: 'POST',
            url: 'deleteModule.php',
            data: {
              moduleCode: moduleCode
            }
          }).done(function(response) {
            if (response === 'success') {
              // Remove the module from our local data
              moduleData = moduleData.filter(m => m.code !== moduleCode);
              
              // Update the UI
              populateModulesTable(moduleData);
              updateModuleDropdown(moduleData);
              updateModuleCount(moduleData.length);
              
              // Also refresh questions since some might have been deleted
              loadDashboardData();
            } else {
              alert(response);
            }
          }).fail(function() {
            alert('An error occurred while deleting the module');
          });
        }
      });
    });
    
    // Ensure all modules are loaded on document ready
    $(document).ready(function() {
      // Load modules directly from the source
      $.ajax({
        method: 'GET',
        url: '../data/modules.json',
        dataType: 'json',
        cache: false // Prevent caching to always get fresh data
      }).done(function(response) {
        if (response && response.modules) {
          console.log("Directly loaded modules for table:", response.modules.length, "modules");
          
          // Populate the table directly
          let html = '';
          if (response.modules.length === 0) {
            html = '<tr><td colspan="6" class="text-center">No modules found</td></tr>';
          } else {
            response.modules.forEach(module => {
              html += `
                <tr>
                  <td>${module.code}</td>
                  <td>${module.name}</td>
                  <td>${module.tutor || 'Not assigned'}</td>
                  <td>-</td>
                  <td>-</td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary edit-module-btn" data-code="${module.code}" data-name="${module.name}" data-tutor="${module.tutor || ''}">
                      <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-outline-danger delete-module-btn" data-code="${module.code}" data-name="${module.name}" title="Delete module">
                      <i class="fas fa-trash"></i> Delete
                    </button>
                  </td>
                </tr>
              `;
            });
          }
          
          $('#modules-table tbody').html(html);
        } else {
          console.error("Invalid modules data format in direct load");
        }
      }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error('Direct modules load error:', textStatus, errorThrown);
      });
    });
  </script>
  
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
</body>

</html>