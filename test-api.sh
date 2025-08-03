#!/bin/bash

# Base URL for the API
BASE_URL="http://localhost:8080"

# Function to print section headers
print_header() {
    echo -e "\n$1"
}

# Function to prompt user to continue
prompt_user() {
    echo -e "\n$1"
    read -p "Press Enter to continue..."
}

# Function to format JSON output (simple line breaks after array items)
format_output() {
    local output="$1"
    echo "$output" | sed 's/},{/},\n{/g'
}

# Clear screen
clear

echo "Task API Test Suite"
echo "Base URL: $BASE_URL"
echo "-------------------"

# Test 1: Create three tasks
prompt_user "Test 1: Creating three new tasks (POST /tasks)"
print_header "Creating Tasks: Test Task 1, Test Task 2, Test Task 3"
echo "Response (Task 1):"
output=$(curl -s -X POST "$BASE_URL/tasks" \
     -H "Content-Type: application/json" \
     -d '{"title":"Test Task 1","description":"Sample task 1"}')
format_output "$output"
echo -e "\nResponse (Task 2):"
output=$(curl -s -X POST "$BASE_URL/tasks" \
     -H "Content-Type: application/json" \
     -d '{"title":"Test Task 2","description":"Sample task 2"}')
format_output "$output"
echo -e "\nResponse (Task 3):"
output=$(curl -s -X POST "$BASE_URL/tasks" \
     -H "Content-Type: application/json" \
     -d '{"title":"Test Task 3","description":"Sample task 3"}')
format_output "$output"
echo -e "\n"

# Test 2: List all tasks
prompt_user "Test 2: Listing all tasks (GET /tasks)"
print_header "Listing All Tasks"
echo "Response:"
output=$(curl -s "$BASE_URL/tasks")
format_output "$output"
echo -e "\n"

# Test 3: Get a task by ID (ID=1)
prompt_user "Test 3: Retrieving task with ID=1 (GET /tasks/1)"
print_header "Getting Task ID=1"
echo "Response:"
output=$(curl -s "$BASE_URL/tasks/1")
format_output "$output"
echo -e "\n"

# Test 4: Update a task (ID=2)
prompt_user "Test 4: Updating task with ID=2 (PUT /tasks/2)"
print_header "Updating Task ID=2"
echo "Response:"
output=$(curl -s -X PUT "$BASE_URL/tasks/2" \
     -H "Content-Type: application/json" \
     -d '{"title":"Updated Task 2","description":"Updated description","status":"completed"}')
format_output "$output"
echo -e "\n"

# Test 5: Filter tasks by status (completed)
prompt_user "Test 5: Filtering tasks by status=completed (GET /tasks?status=completed)"
print_header "Filtering Tasks (status=completed)"
echo "Response:"
output=$(curl -s "$BASE_URL/tasks?status=completed")
format_output "$output"
echo -e "\n"

# Test 6: Delete a task (ID=3)
prompt_user "Test 6: Deleting task with ID=3 (DELETE /tasks/3)"
print_header "Deleting Task ID=3"
echo "Response:"
output=$(curl -s -X DELETE "$BASE_URL/tasks/3")
format_output "$output"
echo -e "\n"

# Test 7: List all tasks after single deletion
prompt_user "Test 7: Listing all tasks after deleting ID=3 (GET /tasks)"
print_header "Listing All Tasks After Single Deletion"
echo "Response:"
output=$(curl -s "$BASE_URL/tasks")
format_output "$output"
echo -e "\n"

# Test 8: Delete all tasks
prompt_user "Test 8: Deleting all tasks (DELETE /tasks)"
print_header "Deleting All Tasks"
echo "Response:"
output=$(curl -s -X DELETE "$BASE_URL/tasks")
format_output "$output"
echo -e "\n"

# Test 9: List tasks to confirm empty state after delete all
prompt_user "Test 9: Listing tasks to confirm empty state after delete all (GET /tasks)"
print_header "Listing Tasks After Delete All"
echo "Response:"
output=$(curl -s "$BASE_URL/tasks")
format_output "$output"
echo -e "\n"

echo -e "-------------------"
echo "All Tests Completed"