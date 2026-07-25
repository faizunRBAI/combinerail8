variable "project_name" {
  description = "Project name used as resource prefix and tag"
  type        = string
}

variable "ssh_public_key" {
  description = "SSH public key material for EC2 key pair"
  type        = string
}
