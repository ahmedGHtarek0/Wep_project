# PROJECT PRESENTATION: Trendy Clothing Store

### 1. Problem Statement
Traditional clothing stores struggle with stock fragmentation, slow order processing, and disconnected customer feedback. Scaling a manual inventory system often leads to revenue loss and customer dissatisfaction.

### 2. Project Idea
Trendy is a unified management system that bridges the gap between customer experience and backend fulfillment. It utilizes a NoSQL database for flexible product schemas and a modular PHP architecture for scalability.

### 3. Objectives
- Streamline inventory management with automated stock alerts.
- Provide a premium, luxury-style shopping experience for customers.
- Enable data-driven decision-making via an admin analytics dashboard.
- Integrate AI-driven customer support for 24/7 engagement.

### 4. System Architecture
- **Layer 1 (UI)**: Modern CSS3 and Vanilla JS for smooth interactions.
- **Layer 2 (Controller)**: PHP Router and Controllers handling business logic.
- **Layer 3 (Database)**: MongoDB for high-speed, schema-less data storage.

### 5. Database Design (MongoDB Collections)
- **Users**: RBAC (Super Admin, Admin, Customer).
- **Products**: Detailed attributes (sizes, colors, stock).
- **Categories**: Taxonomies for better search.
- **Orders**: Relational references to Users and Products.
- **Inventory**: Log of stock movements.

### 6. Unique Features
- **Chatbot**: Integrated rule-based AI.
- **Visuals**: Chart.js for revenue trends.
- **Security**: Password hashing and session protection.

### 7. Challenges & Solutions
- **Challenge**: State management without frameworks.
- **Solution**: Efficient use of Session storage and modular JS modules.

### 8. Conclusion
Trendy demonstrates a scalable, graduation-level architecture that proves modern web apps can be powerful without the bloat of heavy frontend frameworks.
