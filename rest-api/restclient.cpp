#include <iostream>
#include <fstream>
#include <string>

using namespace std;

// Extract is_registered from JSON (simple parsing)
string get_is_registered(const string& response) {
    string key = "\"is_registered\":\"";
    size_t start = response.find(key);

    if (start == string::npos) return "";

    start += key.length();
    size_t end = response.find("\"", start);

    return response.substr(start, end - start);
}

int main() {
    string user_id;
    cout << "Enter user_id: ";
    cin >> user_id;

    // Build curl command
    string command = "curl -s -X POST http://localhost/rest-serv/service.php "
                     "-H \"Content-Type: application/json\" "
                     "-d \"{\\\"user_id\\\":\\\"" + user_id + "\\\"}\" > response.txt";

    // Execute curl
    system(command.c_str());

    // Read response
    ifstream file("response.txt");
    string response((istreambuf_iterator<char>(file)),
                     istreambuf_iterator<char>());

    // for debugging purpose only, uncomment below:
	//cout << "Raw Response: " << response << endl;

    // Extract value
    string is_registered = get_is_registered(response);

    cout << "is_registered: " << is_registered << endl;

    return 0;
}
