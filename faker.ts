const applicationPassword = "NZo5 4tfR kIa6 4ryr JElh pkRX"; // Spaces removed
const username = "root"; // Verify this is your actual WordPress username
const siteUrl = "http://localhost";
const USERNAME = "root";
const APP_PASSWORD = "NZo5 4tfR kIa6 4ryr JElh pkRX";

const postData = async () => {
  const endpoint = `${siteUrl}/wp-json/wp/v2/posts`;

  const newPost = {
    title: "New Realizacja Title",
    content: "This is the content for the new 'realizacje' post.",
    status: "publish",
  };

  const credentials = `${username}:${applicationPassword}`;
  const base64Credentials = Buffer.from(credentials).toString("base64");
  const token = Buffer.from(`${USERNAME}:${APP_PASSWORD}`).toString("base64");

  try {
    const response = await fetch(endpoint, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Basic ${token}`,
      },
      body: JSON.stringify(newPost),
    });

    if (!response.ok) {
      const errorBody = await response.json();
      console.error("Error details:", errorBody);
      throw new Error(
        `HTTP error! Status: ${response.status}. Message: ${
          errorBody.message || "Unknown error."
        }`
      );
    }

    const createdPost = await response.json();
    console.log("Successfully created 'realizacje' post:", createdPost);
    return createdPost;
  } catch (error) {
    console.error("Error creating 'realizacje' post:", error);
  }
};

postData();
