registered_stores = [{"name": "pastilan ni", "location": "asd", "contact": "asd"}]
users = [{"username": "test", "password": "test"}]

def menu():
    print ("I work here")
    choice = int(input("Select an option: "))

def stores():
        while True:
            store_name = input("Enter store name: ")
            if any(store["name"] == store_name for store in registered_stores):
                print ("Store already registered!")
                continue
            elif store_name == "exit":
                break
            store_location = input("Enter store location: ")
            store_contact = input ("Enter store contact number: ")

            info = {
            "name": store_name,
            "location": store_location,
            "contact": store_contact
            }

            registered_stores.append(info)
            print ("Store registered successfully!")
            mainUI()
    
def login():
        while True:
            clientuser = input("Enter Username: ")
            clientpass = input ("Enter Password: ")
            for user in users:
                if user["username"] == clientuser and user["password"] == clientpass:
                    menu()
                    break
            else:
                print ("Invalid username or password.")
                continue
            break

def register():
        while True:
            username = input("Enter username: ")
            
            if any(user["username"] == username for user in users):
                print ("Username already exists!")
                continue
            elif username == "exit":
                break
            password = input("Enter password: ")

            userinfo = {
                "username": username,
                "password": password
            }
            users.append(userinfo)
            print ("Account created succesfully!")
            mainUI()

def mainUI():
    print ("\nInventory Management System\n")
    print ("1. Register a store")
    print ("2. Login")
    print ("3. Create an account")
    print ("4. View registered stores")
    print ("5. Exit")

    choice = int(input("\nSelect an option: "))
    if choice == 1:
        stores()
    elif choice == 2:
        login()
    elif choice == 3:
        register()
    elif choice == 4:
        print ("lol")
    elif choice == 5:
        print ("Exiting...")
        exit
    else:
        print ("Invalid choice.")
        mainUI()

mainUI()